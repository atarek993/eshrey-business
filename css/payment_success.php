<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

$enrollmentId = $_GET['enrollment'] ?? '';

if (!$enrollmentId) {
    header('Location: courses.php');
    exit;
}

// Get enrollment details
$stmt = $pdo->prepare("
    SELECT e.*, c.course_id, c.title, c.image, c.instructor 
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.id = ? AND e.payment_status = 'completed'
");
$stmt->execute([$enrollmentId]);
$enrollment = $stmt->fetch();

if (!$enrollment) {
    header('Location: courses.php');
    exit;
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تم الدفع بنجاح - أكاديمية إشترى</title>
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
        .success-container {
            max-width: 650px;
            margin: 0 auto;
        }
        .success-card {
            background: white;
            border-radius: 16px;
            padding: 50px 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            text-align: center;
        }
        .success-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: scaleIn 0.5s ease-out;
        }
        .success-icon i {
            font-size: 50px;
            color: white;
        }
        @keyframes scaleIn {
            0% { transform: scale(0); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .success-title {
            font-size: 32px;
            font-weight: bold;
            color: #2d4d53;
            margin-bottom: 15px;
        }
        .success-message {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.8;
        }
        .course-details {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            margin: 30px 0;
            text-align: right;
        }
        .course-details img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .course-details h3 {
            font-size: 20px;
            font-weight: bold;
            color: #2d4d53;
            margin-bottom: 10px;
        }
        .course-details p {
            color: #666;
            margin: 5px 0;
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
        .transaction-id {
            background: #fff3cd;
            color: #856404;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 13px;
            margin-top: 20px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-card">
            <div class="success-icon">
                <i class="fa fa-check"></i>
            </div>
            
            <h1 class="success-title">تم الدفع بنجاح! 🎉</h1>
            <p class="success-message">
                مبروك! تم تسجيلك في الدورة بنجاح<br>
                يمكنك الآن البدء في مشاهدة الدروس والاستفادة من المحتوى
            </p>
            
            <div class="course-details">
                <img src="<?php echo htmlspecialchars($enrollment['image']); ?>" alt="">
                <h3><?php echo htmlspecialchars($enrollment['title']); ?></h3>
                <p><i class="fa fa-user"></i> المدرب: <?php echo htmlspecialchars($enrollment['instructor']); ?></p>
                <p><i class="fa fa-money"></i> المبلغ المدفوع: <?php echo formatPrice($enrollment['amount_paid']); ?></p>
                <p><i class="fa fa-calendar"></i> تاريخ التسجيل: <?php echo date('Y-m-d H:i', strtotime($enrollment['enrolled_at'])); ?></p>
            </div>
            
            <div class="transaction-id">
                <i class="fa fa-info-circle"></i> 
                رقم العملية: <?php echo htmlspecialchars($enrollment['transaction_id']); ?>
            </div>
            
            <div class="action-buttons">
                <a href="course.php?id=<?php echo htmlspecialchars($enrollment['course_id']); ?>" class="btn-primary-action">
                    <i class="fa fa-play-circle"></i> ابدأ التعلم الآن
                </a>
                <a href="courses.php" class="btn-secondary-action">
                    <i class="fa fa-graduation-cap"></i> تصفح دورات أخرى
                </a>
            </div>
        </div>
    </div>
</body>
</html>

