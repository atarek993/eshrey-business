<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../auth/login.php');
    exit;
}

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'change_password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Get current user
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        
        if (!password_verify($currentPassword, $user['password'])) {
            setFlashMessage('error', 'كلمة المرور الحالية غير صحيحة');
        } elseif ($newPassword !== $confirmPassword) {
            setFlashMessage('error', 'كلمات المرور الجديدة غير متطابقة');
        } elseif (strlen($newPassword) < 6) {
            setFlashMessage('error', 'كلمة المرور يجب أن تكون 6 أحرف على الأقل');
        } else {
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashedPassword, $_SESSION['user_id']]);
            setFlashMessage('success', 'تم تغيير كلمة المرور بنجاح');
        }
        
        header('Location: settings.php');
        exit;
    }
    
    if ($action === 'update_profile') {
        $fullName = sanitizeInput($_POST['full_name']);
        $email = sanitizeInput($_POST['email']);
        $phone = sanitizeInput($_POST['phone']);
        
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?");
        $stmt->execute([$fullName, $email, $phone, $_SESSION['user_id']]);
        
        $_SESSION['user_name'] = $fullName;
        $_SESSION['user_email'] = $email;
        
        setFlashMessage('success', 'تم تحديث البيانات بنجاح');
        header('Location: settings.php');
        exit;
    }
}

// Get current user data
$currentUser = getCurrentUser($pdo);

// Get system statistics
$systemStats = [
    'database_size' => $pdo->query("
        SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) 
        FROM information_schema.TABLES 
        WHERE table_schema = DATABASE()
    ")->fetchColumn() . ' MB',
    'total_records' => $pdo->query("
        SELECT SUM(table_rows) 
        FROM information_schema.TABLES 
        WHERE table_schema = DATABASE()
    ")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>الإعدادات - أكاديمية إشترى</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Cairo&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Cairo', sans-serif; }
        body { background: #f5f4ec; padding-top: 70px; }
        .sidebar {
            position: fixed; top: 70px; right: 0; width: 250px;
            height: calc(100vh - 70px); background: white;
            box-shadow: -2px 0 10px rgba(0,0,0,0.1);
            padding: 20px 0; overflow-y: auto;
        }
        .sidebar-menu { list-style: none; padding: 0; margin: 0; }
        .sidebar-menu li { margin: 5px 0; }
        .sidebar-menu a {
            display: block; padding: 12px 25px; color: #4a4a4a;
            text-decoration: none; transition: all 0.3s ease;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: #235560; color: white;
        }
        .sidebar-menu i { margin-left: 10px; width: 20px; text-align: center; }
        .main-content { margin-right: 270px; padding: 30px; }
        .navbar-inverse { background: #235560; border: none; }
        
        .settings-card {
            background: white; padding: 30px; border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08); margin-bottom: 20px;
        }
        .settings-card h4 {
            margin-top: 0; padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            color: #2d4d53; font-weight: bold;
        }
        
        .form-group label {
            font-weight: 600; color: #4a4a4a; margin-bottom: 8px;
        }
        .form-control {
            border: 2px solid #e0e0e0; border-radius: 8px;
            padding: 12px 15px; font-size: 14px;
        }
        .form-control:focus {
            border-color: #235560;
            box-shadow: 0 0 0 3px rgba(35, 85, 96, 0.1);
        }
        
        .btn-save {
            background: linear-gradient(135deg, #235560 0%, #2d6e7c 100%);
            color: white; padding: 12px 30px; border: none;
            border-radius: 8px; cursor: pointer; font-weight: bold;
        }
        .btn-save:hover {
            background: linear-gradient(135deg, #1f4148 0%, #235560 100%);
        }
        
        .info-box {
            background: #f8f9fa; padding: 15px;
            border-radius: 8px; margin-bottom: 20px;
        }
        .info-box strong {
            display: inline-block; width: 150px; color: #666;
        }
        
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-right: 0; padding: 15px; }
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <nav class="navbar navbar-inverse navbar-fixed-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="navbar-brand" href="index.php">
                    <i class="fa fa-graduation-cap"></i> لوحة تحكم الأكاديمية
                </a>
            </div>
            <ul class="nav navbar-nav navbar-left">
                <li><a href="../index.php" target="_blank"><i class="fa fa-external-link"></i> عرض الموقع</a></li>
                <li><a href="../auth/logout.php"><i class="fa fa-sign-out"></i> تسجيل الخروج</a></li>
            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar">
        <ul class="sidebar-menu">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> الرئيسية</a></li>
            <li><a href="courses.php"><i class="fa fa-book"></i> إدارة الدورات</a></li>
            <li><a href="users.php"><i class="fa fa-users"></i> إدارة المستخدمين</a></li>
            <li><a href="enrollments.php"><i class="fa fa-list"></i> التسجيلات</a></li>
            <li><a href="transactions.php"><i class="fa fa-money"></i> المعاملات المالية</a></li>
            <li><a href="content.php"><i class="fa fa-video-camera"></i> محتوى الدورات</a></li>
            <li><a href="settings.php" class="active"><i class="fa fa-cog"></i> الإعدادات</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <?php $flash = getFlashMessage(); if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?>" style="padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <?php echo $flash['message']; ?>
            </div>
        <?php endif; ?>
        
        <h2 style="margin-bottom: 30px; color: #2d4d53;">
            <i class="fa fa-cog"></i> الإعدادات
        </h2>
        
        <div class="row">
            <div class="col-md-6">
                <!-- Profile Settings -->
                <div class="settings-card">
                    <h4><i class="fa fa-user"></i> البيانات الشخصية</h4>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="update_profile">
                        
                        <div class="form-group">
                            <label>الاسم الكامل</label>
                            <input type="text" name="full_name" class="form-control" 
                                   value="<?php echo htmlspecialchars($currentUser['full_name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?php echo htmlspecialchars($currentUser['email']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>رقم الهاتف</label>
                            <input type="text" name="phone" class="form-control" 
                                   value="<?php echo htmlspecialchars($currentUser['phone'] ?? ''); ?>">
                        </div>
                        
                        <button type="submit" class="btn-save">
                            <i class="fa fa-save"></i> حفظ التعديلات
                        </button>
                    </form>
                </div>
                
                <!-- Change Password -->
                <div class="settings-card">
                    <h4><i class="fa fa-lock"></i> تغيير كلمة المرور</h4>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="change_password">
                        
                        <div class="form-group">
                            <label>كلمة المرور الحالية</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label>كلمة المرور الجديدة</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label>تأكيد كلمة المرور</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        
                        <button type="submit" class="btn-save">
                            <i class="fa fa-key"></i> تغيير كلمة المرور
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- System Information -->
                <div class="settings-card">
                    <h4><i class="fa fa-info-circle"></i> معلومات النظام</h4>
                    
                    <div class="info-box">
                        <strong>PHP Version:</strong> <?php echo phpversion(); ?>
                    </div>
                    
                    <div class="info-box">
                        <strong>حجم قاعدة البيانات:</strong> <?php echo $systemStats['database_size']; ?>
                    </div>
                    
                    <div class="info-box">
                        <strong>إجمالي السجلات:</strong> <?php echo number_format($systemStats['total_records']); ?>
                    </div>
                    
                    <div class="info-box">
                        <strong>آخر تسجيل دخول:</strong> 
                        <?php echo $currentUser['last_login'] ? date('Y-m-d H:i', strtotime($currentUser['last_login'])) : 'لم يسجل بعد'; ?>
                    </div>
                </div>
                
                <!-- Application Settings -->
                <div class="settings-card">
                    <h4><i class="fa fa-sliders"></i> إعدادات التطبيق</h4>
                    
                    <div class="info-box">
                        <strong>اسم التطبيق:</strong> Eshtery Business Academy
                    </div>
                    
                    <div class="info-box">
                        <strong>البريد الإلكتروني:</strong> academy@eshterybusiness.com
                    </div>
                    
                    <div class="info-box">
                        <strong>الهاتف:</strong> +20 106 333 9726
                    </div>
                    
                    <div class="info-box">
                        <strong>العنوان:</strong> 12 Street 161, Maadi, Cairo
                    </div>
                </div>
                
                <!-- Payment Gateway Info -->
                <div class="settings-card">
                    <h4><i class="fa fa-credit-card"></i> بوابة الدفع</h4>
                    
                    <div class="info-box">
                        <strong>المزود:</strong> Paymob
                    </div>
                    
                    <div class="info-box">
                        <strong>العملة:</strong> EGP (جنيه مصري)
                    </div>
                    
                    <div class="info-box">
                        <strong>الحالة:</strong> <span style="color: #4CAF50; font-weight: bold;">نشط</span>
                    </div>
                    
                    <p style="margin-top: 15px; color: #666; font-size: 13px;">
                        <i class="fa fa-info-circle"></i> 
                        لتغيير إعدادات بوابة الدفع، يرجى تعديل ملف <code>config/payment.php</code>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="../js/jquery-2.1.1.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
</body>
</html>

