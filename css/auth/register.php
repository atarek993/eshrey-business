<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ../index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitizeInput($_POST['full_name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($fullName) || empty($email) || empty($password)) {
        $error = 'يرجى ملء جميع الحقول المطلوبة';
    } elseif (!isValidEmail($email)) {
        $error = 'البريد الإلكتروني غير صالح';
    } elseif (strlen($password) < 6) {
        $error = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل';
    } elseif ($password !== $confirmPassword) {
        $error = 'كلمة المرور غير متطابقة';
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error = 'البريد الإلكتروني مسجل مسبقاً';
        } else {
            // Create user
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO users (full_name, email, phone, password, role, status) 
                VALUES (?, ?, ?, ?, 'student', 'active')
            ");
            
            if ($stmt->execute([$fullName, $email, $phone, $hashedPassword])) {
                $success = 'تم إنشاء الحساب بنجاح! جاري تسجيل الدخول...';
                
                // Auto login
                $userId = $pdo->lastInsertId();
                $_SESSION['user_id'] = $userId;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $fullName;
                $_SESSION['user_role'] = 'student';
                
                // Redirect after 2 seconds
                header('Refresh: 2; URL=../courses.php');
            } else {
                $error = 'حدث خطأ أثناء إنشاء الحساب';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إنشاء حساب - أكاديمية إشترى</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Cairo&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f4ec 0%, #e8e7df 100%);
            font-family: 'Cairo', sans-serif;
            min-height: 100vh;
            padding: 40px 0;
        }
        .auth-container {
            max-width: 500px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .auth-card {
            background: white;
            border-radius: 16px;
            padding: 45px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }
        .auth-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .auth-logo img {
            max-width: 140px;
        }
        .auth-title {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: #2d4d53;
            margin-bottom: 10px;
        }
        .auth-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            font-weight: 600;
            color: #2d4d53;
            margin-bottom: 8px;
            display: block;
            font-size: 14px;
        }
        .form-control {
            height: 48px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #235560;
            box-shadow: 0 0 0 3px rgba(35, 85, 96, 0.1);
        }
        .btn-register {
            width: 100%;
            height: 50px;
            background: linear-gradient(135deg, #235560 0%, #2d6e7c 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        .btn-register:hover {
            background: linear-gradient(135deg, #1f4148 0%, #235560 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(35, 85, 96, 0.4);
        }
        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #fcc;
        }
        .success-message {
            background: #efe;
            color: #3c3;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #cfc;
        }
        .auth-links {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #e0e0e0;
        }
        .auth-links a {
            color: #235560;
            font-weight: 600;
            text-decoration: none;
        }
        .auth-links a:hover {
            text-decoration: underline;
        }
        .back-home {
            text-align: center;
            margin-top: 20px;
        }
        .back-home a {
            color: #666;
            text-decoration: none;
        }
        .back-home a:hover {
            color: #235560;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">
                <img src="../images/logo copy.png" alt="Eshtery Academy">
            </div>
            
            <h1 class="auth-title">إنشاء حساب جديد</h1>
            <p class="auth-subtitle">ابدأ رحلتك التعليمية معنا</p>
            
            <?php if ($error): ?>
                <div class="error-message">
                    <i class="fa fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success-message">
                    <i class="fa fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="full_name">الاسم الكامل *</label>
                    <input type="text" class="form-control" id="full_name" name="full_name" 
                           placeholder="أدخل اسمك الكامل" required
                           value="<?php echo $_POST['full_name'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">البريد الإلكتروني *</label>
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="your@email.com" required
                           value="<?php echo $_POST['email'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">رقم الهاتف</label>
                    <input type="tel" class="form-control" id="phone" name="phone" 
                           placeholder="01xxxxxxxxx"
                           value="<?php echo $_POST['phone'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">كلمة المرور *</label>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="••••••••" required minlength="6">
                    <small style="color: #999;">يجب أن تكون 6 أحرف على الأقل</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">تأكيد كلمة المرور *</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                           placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn-register">
                    <i class="fa fa-user-plus"></i> إنشاء حساب
                </button>
            </form>
            
            <div class="auth-links">
                لديك حساب بالفعل؟ <a href="login.php">سجل دخولك</a>
            </div>
        </div>
        
        <div class="back-home">
            <a href="../index.php"><i class="fa fa-arrow-right"></i> العودة للرئيسية</a>
        </div>
    </div>
</body>
</html>

