<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $currentUrl = urlencode($_SERVER['REQUEST_URI']);
    header('Location: auth/login.php?redirect=' . $currentUrl);
    exit;
}

$courseId = $_GET['course_id'] ?? '';

// Fetch course details
$stmt = $pdo->prepare("SELECT * FROM courses WHERE course_id = ? AND status = 'active'");
$stmt->execute([$courseId]);
$course = $stmt->fetch();

if (!$course) {
    header('Location: courses.php');
    exit;
}

// Check if already enrolled
if (isEnrolled($pdo, $_SESSION['user_id'], $course['id'])) {
    setFlashMessage('info', 'أنت مسجل بالفعل في هذه الدورة');
    header('Location: course.php?id=' . $courseId);
    exit;
}

// Get current user
$user = getCurrentUser($pdo);
$flashMessage = getFlashMessage();
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إتمام الشراء - <?php echo htmlspecialchars($course['title']); ?></title>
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
        .checkout-container {
            max-width: 1100px;
            margin: 40px auto 80px;
            padding: 0 20px;
        }
        .page-header {
            text-align: center;
            margin-bottom: 50px;
        }
        .page-header h1 {
            font-size: 36px;
            font-weight: bold;
            color: #2d4d53;
            margin-bottom: 10px;
        }
        .page-header p {
            color: #666;
            font-size: 16px;
        }
        .checkout-card {
            background: white;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }
        .checkout-card h2 {
            font-size: 24px;
            font-weight: bold;
            color: #2d4d53;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        .course-summary {
            display: flex;
            gap: 25px;
            margin-bottom: 25px;
        }
        .course-summary img {
            width: 180px;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .course-info h3 {
            font-size: 22px;
            font-weight: bold;
            color: #2d4d53;
            margin: 0 0 10px 0;
        }
        .course-info p {
            color: #666;
            margin: 5px 0;
            font-size: 15px;
        }
        .course-info .rating {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #f4c150;
            font-weight: bold;
        }
        .benefits-list {
            list-style: none;
            padding: 0;
            margin: 25px 0;
        }
        .benefits-list li {
            padding: 12px 0;
            padding-right: 35px;
            position: relative;
            border-bottom: 1px solid #f5f5f5;
            color: #4a4a4a;
            font-size: 15px;
        }
        .benefits-list li:last-child {
            border-bottom: none;
        }
        .benefits-list li:before {
            content: "\f00c";
            font-family: FontAwesome;
            position: absolute;
            right: 0;
            color: #235560;
            font-weight: bold;
            font-size: 16px;
        }
        .price-summary {
            background: linear-gradient(135deg, #f8f9fa 0%, #f0f1f3 100%);
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 16px;
            color: #4a4a4a;
        }
        .price-row.total {
            border-top: 2px solid #ddd;
            padding-top: 15px;
            margin-top: 15px;
            font-size: 26px;
            font-weight: bold;
            color: #235560;
        }
        .btn-pay {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #235560 0%, #2d6e7c 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(35, 85, 96, 0.3);
        }
        .btn-pay:hover {
            background: linear-gradient(135deg, #1f4148 0%, #235560 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(35, 85, 96, 0.4);
        }
        .security-badges {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin-top: 25px;
            flex-wrap: wrap;
        }
        .security-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 14px;
            background: white;
            padding: 8px 15px;
            border-radius: 20px;
            border: 1px solid #e0e0e0;
        }
        .security-badge i {
            color: #235560;
            font-size: 18px;
        }
        .terms-notice {
            text-align: center;
            color: #999;
            font-size: 13px;
            margin-top: 20px;
            line-height: 1.6;
        }
        .terms-notice a {
            color: #235560;
            text-decoration: none;
        }
        .terms-notice a:hover {
            text-decoration: underline;
        }
        .user-info-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .user-info-box p {
            margin: 8px 0;
            color: #666;
        }
        .user-info-box strong {
            color: #2d4d53;
        }
        @media (max-width: 767px) {
            .course-summary {
                flex-direction: column;
            }
            .course-summary img {
                width: 100%;
                height: 200px;
            }
        }
    </style>
</head>
<body>
    <?php require_once 'includes/navbar.php'; ?>

    <div class="checkout-container">
        <?php if ($flashMessage): ?>
            <?php
                $alertTypeMap = [
                    'success' => 'alert-success',
                    'error' => 'alert-danger',
                    'info' => 'alert-info',
                    'warning' => 'alert-warning'
                ];
                $alertClass = $alertTypeMap[$flashMessage['type']] ?? 'alert-info';
            ?>
            <div class="alert <?php echo $alertClass; ?>" role="alert" style="direction: rtl; text-align: right;">
                <?php echo htmlspecialchars($flashMessage['message']); ?>
            </div>
        <?php endif; ?>

        <div class="page-header">
            <h1><i class="fa fa-shopping-cart"></i> إتمام عملية الشراء</h1>
            <p>أنت على بُعد خطوة واحدة من بدء رحلتك التعليمية</p>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <!-- Course Details -->
                <div class="checkout-card">
                    <h2>تفاصيل الدورة</h2>
                    <div class="course-summary">
                        <img src="<?php echo htmlspecialchars($course['image']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>">
                        <div class="course-info">
                            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                            <p><i class="fa fa-user"></i> بواسطة <?php echo htmlspecialchars($course['instructor']); ?></p>
                            <p>
                                <span class="rating">
                                    <?php echo $course['rating']; ?> <i class="fa fa-star"></i>
                                </span>
                                <span style="color: #999;">(<?php echo $course['reviews_count']; ?> تقييم)</span>
                            </p>
                            <p>
                                <i class="fa fa-clock-o"></i> <?php echo $course['duration']; ?> • 
                                <i class="fa fa-play-circle"></i> <?php echo $course['lessons_count']; ?>
                            </p>
                        </div>
                    </div>
                    
                    <h3 style="font-size: 18px; margin: 25px 0 15px 0; font-weight: bold;">ما الذي ستحصل عليه:</h3>
                    <ul class="benefits-list">
                        <li>وصول كامل مدى الحياة للدورة</li>
                        <li>شهادة إتمام معتمدة عند الانتهاء</li>
                        <li>موارد ومواد قابلة للتحميل</li>
                        <li>الوصول عبر الموبايل والكمبيوتر</li>
                        <li>دعم فني مباشر من فريقنا</li>
                        <li>تحديثات مجانية للمحتوى</li>
                    </ul>
                </div>

                <!-- User Info -->
                <div class="checkout-card">
                    <h2>معلومات المشترك</h2>
                    <div class="user-info-box">
                        <p><strong>الاسم:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
                        <p><strong>البريد الإلكتروني:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                        <?php if ($user['phone']): ?>
                            <p><strong>الهاتف:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                        <?php endif; ?>
                    </div>
                    <p style="color: #666; font-size: 14px; margin-top: 15px;">
                        <i class="fa fa-info-circle"></i> سيتم إرسال تفاصيل الدورة إلى بريدك الإلكتروني
                    </p>
                </div>
            </div>
            
            <div class="col-md-4">
                <!-- Order Summary -->
                <div class="checkout-card" style="position: sticky; top: 100px;">
                    <h2>ملخص الطلب</h2>
                    
                    <div class="price-summary">
                        <div class="price-row">
                            <span>سعر الدورة:</span>
                            <span><?php echo formatPrice($course['price']); ?></span>
                        </div>
                        <?php if ($course['original_price'] && $course['original_price'] > $course['price']): ?>
                            <div class="price-row" style="color: #999; text-decoration: line-through;">
                                <span>السعر الأصلي:</span>
                                <span><?php echo formatPrice($course['original_price']); ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="price-row total">
                            <span>الإجمالي:</span>
                            <span><?php echo formatPrice($course['price']); ?></span>
                        </div>
                    </div>
                    
                    <form action="process_payment.php" method="POST">
                        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                        <button type="submit" class="btn-pay">
                            <i class="fa fa-lock"></i> الدفع الآمن الآن
                        </button>
                    </form>
                    
                    <div class="security-badges">
                        <div class="security-badge">
                            <i class="fa fa-shield"></i>
                            <span>دفع آمن</span>
                        </div>
                        <div class="security-badge">
                            <i class="fa fa-lock"></i>
                            <span>SSL مشفر</span>
                        </div>
                        <div class="security-badge">
                            <i class="fa fa-credit-card"></i>
                            <span>فيزا/ماستر</span>
                        </div>
                    </div>
                    
                    <p class="terms-notice">
                        بإتمام عملية الشراء، أنت توافق على<br>
                        <a href="Terms.php">الشروط والأحكام</a> الخاصة بنا
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="js/jquery-2.1.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>

