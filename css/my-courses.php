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

// Fetch user's enrolled courses
$stmt = $pdo->prepare("
    SELECT 
        c.*,
        e.enrolled_at,
        e.payment_status,
        e.amount_paid,
        COUNT(DISTINCT cc.id) as total_lessons,
        COUNT(DISTINCT CASE WHEN up.completed = 1 THEN up.lesson_id END) as completed_lessons
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    LEFT JOIN course_content cc ON cc.course_id = c.id
    LEFT JOIN user_progress up ON up.course_id = c.id AND up.user_id = e.user_id
    WHERE e.user_id = ? AND e.payment_status = 'completed'
    GROUP BY c.id, e.enrolled_at, e.payment_status, e.amount_paid
    ORDER BY e.enrolled_at DESC
");
$stmt->execute([$userId]);
$enrolledCourses = $stmt->fetchAll();

// Calculate progress for each course
foreach ($enrolledCourses as &$course) {
    $course['progress'] = 0;
    if ($course['total_lessons'] > 0) {
        $course['progress'] = round(($course['completed_lessons'] / $course['total_lessons']) * 100);
    }
}
unset($course);
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>دوراتي - أكاديمية إشترى</title>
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
        .my-courses-container {
            max-width: 1200px;
            margin: 40px auto 80px;
            padding: 0 20px;
        }
        .page-header {
            text-align: center;
            margin-bottom: 50px;
        }
        .page-header h1 {
            font-size: 42px;
            font-weight: bold;
            color: #2d4d53;
            margin-bottom: 10px;
        }
        .page-header p {
            color: #666;
            font-size: 18px;
        }
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        .empty-state i {
            font-size: 80px;
            color: #ccc;
            margin-bottom: 20px;
        }
        .empty-state h3 {
            font-size: 24px;
            color: #2d4d53;
            margin-bottom: 15px;
        }
        .empty-state p {
            color: #666;
            font-size: 16px;
            margin-bottom: 30px;
        }
        .btn-browse-courses {
            padding: 15px 40px;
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
        .btn-browse-courses:hover {
            background: linear-gradient(135deg, #1f4148 0%, #235560 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(35, 85, 96, 0.3);
            color: white;
            text-decoration: none;
        }
        .enrolled-course {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
            transition: all 0.3s ease;
            display: flex;
            gap: 25px;
        }
        .enrolled-course:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }
        .enrolled-course-image {
            width: 280px;
            height: 180px;
            object-fit: cover;
        }
        .enrolled-course-content {
            flex: 1;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .enrolled-course-title {
            font-size: 22px;
            font-weight: bold;
            color: #2d4d53;
            margin-bottom: 10px;
        }
        .enrolled-course-instructor {
            color: #666;
            margin-bottom: 15px;
            font-size: 15px;
        }
        .progress-section {
            margin: 15px 0;
        }
        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
            color: #666;
        }
        .progress-bar-container {
            width: 100%;
            height: 8px;
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
        }
        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #235560 0%, #2d6e7c 100%);
            border-radius: 10px;
            transition: width 0.5s ease;
        }
        .course-meta {
            display: flex;
            gap: 20px;
            font-size: 14px;
            color: #999;
            margin-top: 10px;
        }
        .course-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        .btn-continue {
            padding: 12px 30px;
            background: linear-gradient(135deg, #235560 0%, #2d6e7c 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-continue:hover {
            background: linear-gradient(135deg, #1f4148 0%, #235560 100%);
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
        }
        .btn-certificate {
            padding: 12px 25px;
            background: white;
            color: #235560;
            border: 2px solid #235560;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-certificate:hover {
            background: #f8f8f8;
            text-decoration: none;
        }
        .btn-certificate.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            border-color: #ccc;
            color: #999;
        }
        @media (max-width: 767px) {
            .enrolled-course {
                flex-direction: column;
            }
            .enrolled-course-image {
                width: 100%;
                height: 200px;
            }
            .course-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <?php require_once 'includes/navbar.php'; ?>

    <div class="my-courses-container">
        <div class="page-header">
            <h1><i class="fa fa-graduation-cap"></i> دوراتي</h1>
            <p>تابع تقدمك وأكمل دوراتك المسجلة</p>
        </div>

        <?php if (empty($enrolledCourses)): ?>
            <div class="empty-state">
                <i class="fa fa-book"></i>
                <h3>لم تسجل في أي دورة بعد</h3>
                <p>استكشف مكتبتنا الواسعة من الدورات وابدأ رحلتك التعليمية اليوم</p>
                <a href="courses.php" class="btn-browse-courses">
                    <i class="fa fa-search"></i> تصفح الدورات
                </a>
            </div>
        <?php else: ?>
            <?php foreach ($enrolledCourses as $course): ?>
                <div class="enrolled-course">
                    <img src="<?php echo htmlspecialchars($course['image']); ?>" 
                         alt="<?php echo htmlspecialchars($course['title']); ?>" 
                         class="enrolled-course-image">
                    <div class="enrolled-course-content">
                        <div>
                            <h3 class="enrolled-course-title">
                                <?php echo htmlspecialchars($course['title']); ?>
                            </h3>
                            <p class="enrolled-course-instructor">
                                <i class="fa fa-user"></i> <?php echo htmlspecialchars($course['instructor']); ?>
                            </p>
                            
                            <div class="progress-section">
                                <div class="progress-label">
                                    <span>التقدم في الدورة</span>
                                    <span><?php echo $course['progress']; ?>%</span>
                                </div>
                                <div class="progress-bar-container">
                                    <div class="progress-bar-fill" style="width: <?php echo $course['progress']; ?>%;"></div>
                                </div>
                            </div>
                            
                            <div class="course-meta">
                                <span><i class="fa fa-calendar"></i> سجلت في: <?php echo date('d/m/Y', strtotime($course['enrolled_at'])); ?></span>
                                <span><i class="fa fa-play-circle"></i> <?php echo $course['completed_lessons']; ?> من <?php echo $course['total_lessons']; ?> درس</span>
                            </div>
                        </div>
                        
                        <div class="course-actions">
                            <a href="course.php?id=<?php echo htmlspecialchars($course['course_id']); ?>" class="btn-continue">
                                <i class="fa fa-play"></i> 
                                <?php echo $course['progress'] > 0 ? 'متابعة التعلم' : 'ابدأ الآن'; ?>
                            </a>
                            <?php if ($course['progress'] >= 100): ?>
                                <a href="certificate.php?course=<?php echo htmlspecialchars($course['course_id']); ?>" class="btn-certificate">
                                    <i class="fa fa-certificate"></i> تحميل الشهادة
                                </a>
                            <?php else: ?>
                                <span class="btn-certificate disabled">
                                    <i class="fa fa-lock"></i> الشهادة (أكمل الدورة)
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <script src="js/jquery-2.1.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>


