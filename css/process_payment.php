<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/PaymobPayment.php';

// Check authentication
if (!isLoggedIn()) {
    die('Unauthorized access');
}

if (!isset($_POST['course_id'])) {
    die('Invalid request');
}

$userId = $_SESSION['user_id'];
$courseId = $_POST['course_id'];

// Get course details
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ? AND status = 'active'");
$stmt->execute([$courseId]);
$course = $stmt->fetch();

if (!$course) {
    die('Course not found');
}

// Check if already enrolled
if (isEnrolled($pdo, $userId, $courseId)) {
    setFlashMessage('info', 'أنت مسجل بالفعل في هذه الدورة');
    header('Location: course.php?id=' . $course['course_id']);
    exit;
}

// Get user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

$paymentConfig = require 'config/payment.php';
$paymentMode = $paymentConfig['mode'] ?? 'live';
$isMockMode = ($paymentMode === 'mock');

// Check for existing enrollment (pending/failed attempts)
$stmt = $pdo->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ? LIMIT 1");
$stmt->execute([$userId, $courseId]);
$existingEnrollment = $stmt->fetch();

try {
    $transactionId = 'TXN-' . time() . '-' . $userId;
    $paymentStatus = $isMockMode ? 'completed' : 'pending';
    $paymentMethod = $isMockMode ? 'mock' : 'paymob';
    
    if ($existingEnrollment) {
        $stmt = $pdo->prepare("
            UPDATE enrollments
            SET transaction_id = ?, amount_paid = ?, currency = 'EGP', payment_status = ?, payment_method = ?, enrolled_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ");
        $stmt->execute([$transactionId, $course['price'], $paymentStatus, $paymentMethod, $existingEnrollment['id']]);
        $enrollmentId = $existingEnrollment['id'];
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO enrollments (user_id, course_id, transaction_id, amount_paid, currency, payment_status, payment_method)
            VALUES (?, ?, ?, ?, 'EGP', ?, ?)
        ");
        $stmt->execute([$userId, $courseId, $transactionId, $course['price'], $paymentStatus, $paymentMethod]);
        $enrollmentId = $pdo->lastInsertId();
    }
    
    // Handle mock/test payments locally
    if ($isMockMode) {
        $stmt = $pdo->prepare("
            INSERT INTO transactions (enrollment_id, transaction_ref, gateway, gateway_order_id, amount, currency, status)
            VALUES (?, ?, 'mock', ?, ?, 'EGP', 'success')
        ");
        $mockGatewayId = 'MOCK-' . $enrollmentId;
        $stmt->execute([$enrollmentId, $transactionId, $mockGatewayId, $course['price']]);
        
        setFlashMessage('success', 'تم إكمال عملية الدفع بنجاح (وضع الاختبار). يمكنك الآن الوصول إلى الدورة.');
        header('Location: payment_success.php?enrollment=' . $enrollmentId . '&mock=1');
        exit;
    }
    
    // Initialize Paymob payment
    $paymob = new PaymobPayment($paymentConfig['paymob']);
    
    // Step 1: Get authentication token
    $authToken = $paymob->getAuthToken();
    
    // Step 2: Create order
    $orderItems = [[
        'name' => $course['title'],
        'amount_cents' => $paymob->toCents($course['price']),
        'description' => $course['subtitle'] ?? $course['description'],
        'quantity' => 1
    ]];
    
    $paymobOrderId = $paymob->createOrder($authToken, $course['price'], $enrollmentId, $orderItems);
    
    // Step 3: Prepare user billing data
    $nameParts = explode(' ', $user['full_name'], 2);
    $userInfo = [
        'email' => $user['email'],
        'first_name' => $nameParts[0],
        'last_name' => $nameParts[1] ?? $nameParts[0],
        'phone' => $user['phone'] ?? '01000000000',
        'city' => 'Cairo'
    ];
    
    // Step 4: Get payment key
    $paymentToken = $paymob->getPaymentKey($authToken, $paymobOrderId, $course['price'], $userInfo);
    
    // Save transaction record
    $stmt = $pdo->prepare("
        INSERT INTO transactions (enrollment_id, transaction_ref, gateway, gateway_order_id, amount, currency, status)
        VALUES (?, ?, 'paymob', ?, ?, 'EGP', 'pending')
    ");
    $stmt->execute([$enrollmentId, $transactionId, $paymobOrderId, $course['price']]);
    
    // Get payment URL
    $paymentUrl = $paymob->getPaymentUrl($paymentToken);
    
    // Redirect to Paymob payment page
    header('Location: ' . $paymentUrl);
    exit;
    
} catch (Exception $e) {
    // Log error
    error_log('Payment processing error: ' . $e->getMessage());
    
    // Update enrollment status to failed
    if (isset($enrollmentId)) {
        $stmt = $pdo->prepare("UPDATE enrollments SET payment_status = 'failed' WHERE id = ?");
        $stmt->execute([$enrollmentId]);
    }
    
    // Show user-friendly error
    setFlashMessage('error', 'عذراً، حدث خطأ أثناء معالجة الدفع. يرجى المحاولة مرة أخرى.');
    header('Location: checkout.php?course_id=' . $course['course_id']);
    exit;
}

