<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

$enrollmentId = $_GET['enrollment'] ?? '';

// Get enrollment details if available
$enrollment = null;
if ($enrollmentId) {
    $stmt = $pdo->prepare("
        SELECT e.*, c.course_id, c.title, c.image 
        FROM enrollments e
        JOIN courses c ON e.course_id = c.id
        WHERE e.id = ?
    ");
    $stmt->execute([$enrollmentId]);
    $enrollment = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>فشل الدفع - أكاديمية إشترى</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Cairo&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f4ec 0%, #e8e7df 100%);
            font-family: 'Cairo', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
        }
        .failed-container {
            max-width: 600px;
            margin: 0 auto;
        }
        .failed-card {
            background: white;
            border-radius: 16px;
            padding: 50px 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            text-align: center;
        }
        .failed-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #f44336 0%, #da190b 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: shake 0.5s ease-out;
        }
        .failed-icon i {
            font-size: 50px;
            color: white;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-10px); }
            20%, 40%, 60%, 80% { transform: translateX(10px); }
        }
        .failed-title {
            font-size: 32px;
            font-weight: bold;
            color: #2d4d53;
            margin-bottom: 15px;
        }
        .failed-message {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.8;
        }
        .reasons-box {
            background: #fff3cd;
            padding: 20px;
            border-radius: 10px;
            margin: 30px 0;
            text-align: right;
        }
        .reasons-box h4 {
            font-size: 18px;
            font-weight: bold;
            color: #856404;
            margin-bottom: 15px;
        }
        .reasons-box ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .reasons-box li {
            padding: 8px 0;
            padding-right: 25px;
            position: relative;
            color: #856404;
        }
        .reasons-box li:before {
            content: "\f111";
            font-family: FontAwesome;
            position: absolute;
            right: 0;
            font-size: 8px;
            top: 14px;
        }
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .btn-primary-action {
            flex: 1;
            min-width: 200px;
            padding: 15px 30px;
            background: linear-gradient(135deg, #235560 0%, #2d6e7c 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-primary-action:hover {
            background: linear-gradient(135deg, #1f4148 0%, #235560 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(35, 85, 96, 0.3);
            color: white;
            text-decoration: none;
        }
        .btn-secondary-action {
            flex: 1;
            min-width: 200px;
            padding: 15px 30px;
            background: white;
            color: #235560;
            border: 2px solid #235560;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-secondary-action:hover {
            background: #f8f8f8;
            text-decoration: none;
        }
        .support-box {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
        }
        .support-box h4 {
            font-size: 16px;
            color: #004085;
            margin-bottom: 10px;
        }
        .support-box p {
            color: #004085;
            margin: 0;
        }
        .support-box a {
            color: #235560;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="failed-container">
        <div class="failed-card">
            <div class="failed-icon">
                <i class="fa fa-times"></i>
            </div>
            
            <h1 class="failed-title">فشلت عملية الدفع</h1>
            <p class="failed-message">
                نأسف! لم تتم عملية الدفع بنجاح<br>
                لم يتم خصم أي مبلغ من حسابك
            </p>
            
            <div class="reasons-box">
                <h4><i class="fa fa-info-circle"></i> الأسباب المحتملة:</h4>
                <ul>
                    <li>رصيد غير كافٍ في البطاقة</li>
                    <li>بيانات البطاقة غير صحيحة</li>
                    <li>انتهاء صلاحية البطاقة</li>
                    <li>رفض البنك للعملية</li>
                    <li>مشكلة مؤقتة في الاتصال</li>
                </ul>
            </div>
            
            <div class="action-buttons">
                <?php if ($enrollment): ?>
                    <a href="checkout.php?course_id=<?php echo htmlspecialchars($enrollment['course_id']); ?>" class="btn-primary-action">
                        <i class="fa fa-refresh"></i> حاول مرة أخرى
                    </a>
                <?php endif; ?>
                <a href="courses.php" class="btn-secondary-action">
                    <i class="fa fa-graduation-cap"></i> تصفح الدورات
                </a>
            </div>
            
            <div class="support-box">
                <h4><i class="fa fa-headphones"></i> هل تحتاج مساعدة؟</h4>
                <p>
                    تواصل مع فريق الدعم الفني عبر<br>
                    <a href="mailto:support@eshterybusiness.com">support@eshterybusiness.com</a><br>
                    أو عبر الواتساب: <a href="https://wa.me/201000000000">+20 100 000 0000</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>

