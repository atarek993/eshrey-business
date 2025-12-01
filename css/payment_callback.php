<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/PaymobPayment.php';

// Get callback data from Paymob
$data = $_GET;

// Log the callback for debugging
error_log('Paymob Callback: ' . json_encode($data));

// Initialize Paymob
$paymentConfig = require 'config/payment.php';
$paymob = new PaymobPayment($paymentConfig['paymob']);

// Verify HMAC for security
if (!$paymob->verifyHmac($data)) {
    error_log('Invalid HMAC in payment callback');
    die('Invalid HMAC signature');
}

try {
    // Extract data
    $enrollmentId = $data['merchant_order_id'] ?? null;
    $success = ($data['success'] ?? 'false') === 'true';
    $transactionId = $data['id'] ?? null;
    $amountCents = $data['amount_cents'] ?? 0;
    
    if (!$enrollmentId) {
        throw new Exception('Missing enrollment ID');
    }
    
    // Get enrollment details
    $stmt = $pdo->prepare("
        SELECT e.*, c.course_id, c.title, u.email, u.full_name 
        FROM enrollments e
        JOIN courses c ON e.course_id = c.id
        JOIN users u ON e.user_id = u.id
        WHERE e.id = ?
    ");
    $stmt->execute([$enrollmentId]);
    $enrollment = $stmt->fetch();
    
    if (!$enrollment) {
        throw new Exception('Enrollment not found');
    }
    
    // Update enrollment status
    $paymentStatus = $success ? 'completed' : 'failed';
    $stmt = $pdo->prepare("
        UPDATE enrollments 
        SET payment_status = ?, enrolled_at = NOW()
        WHERE id = ?
    ");
    $stmt->execute([$paymentStatus, $enrollmentId]);
    
    // Update transaction status
    $stmt = $pdo->prepare("
        UPDATE transactions 
        SET status = ?, gateway_response = ?, updated_at = NOW()
        WHERE enrollment_id = ?
    ");
    $transactionStatus = $success ? 'success' : 'failed';
    $stmt->execute([$transactionStatus, json_encode($data), $enrollmentId]);
    
    if ($success) {
        // Payment successful - update course stats
        $stmt = $pdo->prepare("
            UPDATE courses 
            SET students_count = students_count + 1 
            WHERE id = ?
        ");
        $stmt->execute([$enrollment['course_id']]);
        
        // Send success email
        $subject = 'تم تسجيلك في الدورة: ' . $enrollment['title'];
        $message = "
            <div dir='rtl' style='font-family: Arial, sans-serif;'>
                <h2>مرحباً {$enrollment['full_name']}</h2>
                <p>تم تسجيلك بنجاح في دورة <strong>{$enrollment['title']}</strong></p>
                <p>يمكنك الآن البدء في مشاهدة الدروس من خلال لوحة التحكم الخاصة بك.</p>
                <p><a href='http://localhost:8000/course.php?id={$enrollment['course_id']}' style='background: #235560; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>ابدأ التعلم الآن</a></p>
                <p>شكراً لك،<br>فريق أكاديمية إشترى</p>
            </div>
        ";
        sendEmail($enrollment['email'], $subject, $message);
        
        // Log activity
        logActivity($pdo, $enrollment['user_id'], 'course_enrolled', "Enrolled in: {$enrollment['title']}");
        
        // Redirect to success page
        header('Location: payment_success.php?enrollment=' . $enrollmentId);
    } else {
        // Payment failed
        header('Location: payment_failed.php?enrollment=' . $enrollmentId);
    }
    exit;
    
} catch (Exception $e) {
    error_log('Payment callback error: ' . $e->getMessage());
    die('Payment processing error');
}

