<?php
/**
 * Helper Functions
 */

// Start session if not already started
function initSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Check if user is logged in
function isLoggedIn() {
    initSession();
    return isset($_SESSION['user_id']) && isset($_SESSION['user_email']);
}

// Check if user is admin (session-based)
function isAdmin() {
    initSession();
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Check if user is admin (database-based)
function isAdminUser($pdo, $userId) {
    $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    return $user && $user['role'] === 'admin';
}

// Redirect if not logged in
function requireLogin($redirectUrl = 'login.php') {
    if (!isLoggedIn()) {
        $currentUrl = $_SERVER['REQUEST_URI'];
        header('Location: ' . $redirectUrl . '?redirect=' . urlencode($currentUrl));
        exit;
    }
}

// Redirect if not admin
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: index.php');
        exit;
    }
}

// Get current user data
function getCurrentUser($pdo) {
    if (!isLoggedIn()) {
        return null;
    }
    
    $stmt = $pdo->prepare("SELECT id, full_name, email, phone, role, status FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Check if user is enrolled in a course
function isEnrolled($pdo, $userId, $courseId) {
    $stmt = $pdo->prepare("
        SELECT id FROM enrollments 
        WHERE user_id = ? AND course_id = ? AND payment_status = 'completed'
    ");
    $stmt->execute([$userId, $courseId]);
    return $stmt->fetch() !== false;
}

// Sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Validate email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Generate secure token
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// Format price
function formatPrice($price, $currency = 'ج.م') {
    return number_format($price, 2) . ' ' . $currency;
}

// Time ago function
function timeAgo($timestamp) {
    $time = strtotime($timestamp);
    $diff = time() - $time;
    
    if ($diff < 60) {
        return 'منذ لحظات';
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return 'منذ ' . $minutes . ' دقيقة';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return 'منذ ' . $hours . ' ساعة';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return 'منذ ' . $days . ' يوم';
    } else {
        return date('Y-m-d', $time);
    }
}

// Send email (basic function - can be enhanced with PHPMailer)
function sendEmail($to, $subject, $message, $from = 'academy@eshterybusiness.com') {
    $headers = "From: " . $from . "\r\n";
    $headers .= "Reply-To: " . $from . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    return mail($to, $subject, $message, $headers);
}

// Log activity
function logActivity($pdo, $userId, $action, $details = null) {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO activity_logs (user_id, action, details, ip_address, user_agent) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $userId,
            $action,
            $details,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    } catch (Exception $e) {
        // Log error but don't break the application
        error_log('Activity log error: ' . $e->getMessage());
    }
}

// Get course progress
function getCourseProgress($pdo, $userId, $courseId) {
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(DISTINCT cc.id) as total_lessons,
            COUNT(DISTINCT CASE WHEN up.completed = 1 THEN up.lesson_id END) as completed_lessons
        FROM course_content cc
        LEFT JOIN user_progress up ON cc.id = up.lesson_id AND up.user_id = ?
        WHERE cc.course_id = ?
    ");
    $stmt->execute([$userId, $courseId]);
    $result = $stmt->fetch();
    
    if ($result['total_lessons'] > 0) {
        return round(($result['completed_lessons'] / $result['total_lessons']) * 100);
    }
    
    return 0;
}

// Flash message functions
function setFlashMessage($type, $message) {
    initSession();
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlashMessage() {
    initSession();
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

// Generate random course ID
function generateCourseId($title) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    return $slug . '-' . substr(md5(time()), 0, 6);
}

