<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    $defaultRedirect = (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin')
        ? '../admin/index.php'
        : '../courses.php';
    header('Location: ' . $defaultRedirect);
    exit;
}

$error = '';
$redirect = $_GET['redirect'] ?? '';

// Prevent redirecting to external URLs
if ($redirect && (stripos($redirect, 'http://') === 0 || stripos($redirect, 'https://') === 0)) {
    $redirect = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'يرجى إدخال البريد الإلكتروني وكلمة المرور';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];
            
            // Update last login
            $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $stmt->execute([$user['id']]);
            
            // Redirect
            if (empty($redirect)) {
                $redirect = ($user['role'] === 'admin') ? '../admin/index.php' : '../courses.php';
            }
            header('Location: ' . $redirect);
            exit;
        } else {
            $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة';
        }
    }
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الدخول - أكاديمية إشترى</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Cairo&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f4ec 0%, #e8e7df 100%);
            font-family: 'Cairo', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .auth-container {
            max-width: 450px;
            margin: 50px auto;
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
            margin-bottom: 35px;
        }
        .auth-logo img {
            max-width: 150px;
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
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: 600;
            color: #2d4d53;
            margin-bottom: 8px;
            display: block;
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
        .btn-login {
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
        .btn-login:hover {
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
            
            <h1 class="auth-title">تسجيل الدخول</h1>
            <p class="auth-subtitle">مرحباً بعودتك! سجل دخولك للمتابعة</p>
            
            <?php if ($error): ?>
                <div class="error-message">
                    <i class="fa fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">البريد الإلكتروني</label>
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="your@email.com" required>
                </div>
                
                <div class="form-group">
                    <label for="password">كلمة المرور</label>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn-login">
                    <i class="fa fa-sign-in"></i> تسجيل الدخول
                </button>
            </form>
            
            <div class="auth-links">
                ليس لديك حساب؟ <a href="register.php">سجل الآن</a>
            </div>
        </div>
        
        <div class="back-home">
            <a href="../index.php"><i class="fa fa-arrow-right"></i> العودة للرئيسية</a>
        </div>
    </div>
</body>
</html>

