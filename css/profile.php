<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Require login
if (!isLoggedIn()) {
    header('Location: auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

$userId = $_SESSION['user_id'];
$user = getCurrentUser($pdo);

// Handle form submission
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    $errors = [];
    
    // Validate full name
    if (empty($fullName)) {
        $errors[] = 'الاسم الكامل مطلوب';
    }
    
    // If password change is requested
    if (!empty($newPassword) || !empty($currentPassword)) {
        if (empty($currentPassword)) {
            $errors[] = 'يجب إدخال كلمة المرور الحالية';
        } elseif (!password_verify($currentPassword, $user['password'])) {
            $errors[] = 'كلمة المرور الحالية غير صحيحة';
        }
        
        if (strlen($newPassword) < 6) {
            $errors[] = 'كلمة المرور الجديدة يجب أن تكون 6 أحرف على الأقل';
        }
        
        if ($newPassword !== $confirmPassword) {
            $errors[] = 'كلمة المرور الجديدة غير متطابقة';
        }
    }
    
    if (empty($errors)) {
        try {
            if (!empty($newPassword)) {
                // Update with password
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ?, password = ? WHERE id = ?");
                $stmt->execute([$fullName, $phone, $hashedPassword, $userId]);
            } else {
                // Update without password
                $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ? WHERE id = ?");
                $stmt->execute([$fullName, $phone, $userId]);
            }
            
            $message = 'تم تحديث الملف الشخصي بنجاح';
            $messageType = 'success';
            
            // Refresh user data
            $user = getCurrentUser($pdo);
            $_SESSION['user_name'] = $user['full_name'];
            
        } catch (Exception $e) {
            $errors[] = 'حدث خطأ أثناء التحديث. يرجى المحاولة مرة أخرى.';
        }
    }
    
    if (!empty($errors)) {
        $message = implode('<br>', $errors);
        $messageType = 'danger';
    }
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>الملف الشخصي - أكاديمية إشترى</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Cairo&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f5f4ec;
            font-family: 'Cairo', sans-serif;
            padding-top: 80px;
        }
        .profile-container {
            max-width: 900px;
            margin: 40px auto 80px;
            padding: 0 20px;
        }
        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .page-header h1 {
            font-size: 42px;
            font-weight: bold;
            color: #2d4d53;
            margin-bottom: 10px;
        }
        .page-header p {
            color: #666;
            font-size: 16px;
        }
        .profile-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #235560 0%, #2d6e7c 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
            font-weight: bold;
            margin: 0 auto 30px;
            border: 5px solid #f4c150;
        }
        .form-section {
            margin-bottom: 30px;
        }
        .form-section h3 {
            font-size: 20px;
            font-weight: bold;
            color: #2d4d53;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        .form-group label {
            font-weight: 600;
            color: #2d4d53;
            margin-bottom: 8px;
        }
        .form-control {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #235560;
            box-shadow: 0 0 0 0.2rem rgba(35, 85, 96, 0.1);
        }
        .btn-save {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #235560 0%, #2d6e7c 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-save:hover {
            background: linear-gradient(135deg, #1f4148 0%, #235560 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(35, 85, 96, 0.3);
        }
        .alert {
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 25px;
        }
        .user-stats {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .stat-card {
            flex: 1;
            min-width: 200px;
            background: linear-gradient(135deg, #f8f9fa 0%, #f0f1f3 100%);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-card i {
            font-size: 32px;
            color: #235560;
            margin-bottom: 10px;
        }
        .stat-card .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: #2d4d53;
            margin-bottom: 5px;
        }
        .stat-card .stat-label {
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <?php require_once 'includes/navbar.php'; ?>

    <div class="profile-container">
        <div class="page-header">
            <h1><i class="fa fa-user"></i> الملف الشخصي</h1>
            <p>قم بتحديث معلوماتك الشخصية</p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="profile-card">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
            </div>

            <div class="user-stats">
                <div class="stat-card">
                    <i class="fa fa-graduation-cap"></i>
                    <div class="stat-value">
                        <?php
                        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM enrollments WHERE user_id = ? AND payment_status = 'completed'");
                        $stmt->execute([$userId]);
                        echo $stmt->fetch()['count'];
                        ?>
                    </div>
                    <div class="stat-label">دورة مسجلة</div>
                </div>
                <div class="stat-card">
                    <i class="fa fa-check-circle"></i>
                    <div class="stat-value">
                        <?php
                        $stmt = $pdo->prepare("SELECT COUNT(DISTINCT up.lesson_id) as count FROM user_progress up WHERE up.user_id = ? AND up.completed = 1");
                        $stmt->execute([$userId]);
                        echo $stmt->fetch()['count'];
                        ?>
                    </div>
                    <div class="stat-label">درس مكتمل</div>
                </div>
                <div class="stat-card">
                    <i class="fa fa-calendar"></i>
                    <div class="stat-value"><?php echo date('Y', strtotime($user['created_at'])); ?></div>
                    <div class="stat-label">عضو منذ</div>
                </div>
            </div>

            <form method="POST" action="">
                <div class="form-section">
                    <h3>المعلومات الأساسية</h3>
                    <div class="form-group">
                        <label>الاسم الكامل *</label>
                        <input type="text" name="full_name" class="form-control" 
                               value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>البريد الإلكتروني</label>
                        <input type="email" class="form-control" 
                               value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                        <small class="text-muted">لا يمكن تغيير البريد الإلكتروني</small>
                    </div>
                    <div class="form-group">
                        <label>رقم الهاتف</label>
                        <input type="tel" name="phone" class="form-control" 
                               value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" 
                               placeholder="مثال: 01012345678">
                    </div>
                </div>

                <div class="form-section">
                    <h3>تغيير كلمة المرور (اختياري)</h3>
                    <div class="form-group">
                        <label>كلمة المرور الحالية</label>
                        <input type="password" name="current_password" class="form-control" 
                               placeholder="أدخل كلمة المرور الحالية">
                    </div>
                    <div class="form-group">
                        <label>كلمة المرور الجديدة</label>
                        <input type="password" name="new_password" class="form-control" 
                               placeholder="6 أحرف على الأقل">
                    </div>
                    <div class="form-group">
                        <label>تأكيد كلمة المرور الجديدة</label>
                        <input type="password" name="confirm_password" class="form-control" 
                               placeholder="أعد إدخال كلمة المرور الجديدة">
                    </div>
                </div>

                <button type="submit" class="btn-save">
                    <i class="fa fa-save"></i> حفظ التغييرات
                </button>
            </form>
        </div>
    </div>

    <script src="js/jquery-2.1.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>


