<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../auth/login.php');
    exit;
}

// Get statistics
$stats = [
    'total_users' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn(),
    'total_courses' => $pdo->query("SELECT COUNT(*) FROM courses WHERE status = 'active'")->fetchColumn(),
    'total_enrollments' => $pdo->query("SELECT COUNT(*) FROM enrollments WHERE payment_status = 'completed'")->fetchColumn(),
    'total_revenue' => $pdo->query("SELECT SUM(amount_paid) FROM enrollments WHERE payment_status = 'completed'")->fetchColumn() ?? 0,
];

// Recent enrollments
$recentEnrollments = $pdo->query("
    SELECT e.*, u.full_name, u.email, c.title as course_title
    FROM enrollments e
    JOIN users u ON e.user_id = u.id
    JOIN courses c ON e.course_id = c.id
    WHERE e.payment_status = 'completed'
    ORDER BY e.enrolled_at DESC
    LIMIT 10
")->fetchAll();

// Popular courses
$popularCourses = $pdo->query("
    SELECT c.*, COUNT(e.id) as enrollment_count
    FROM courses c
    LEFT JOIN enrollments e ON c.id = e.course_id AND e.payment_status = 'completed'
    WHERE c.status = 'active'
    GROUP BY c.id
    ORDER BY enrollment_count DESC
    LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>لوحة التحكم - أكاديمية إشترى</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Cairo&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }
        body {
            background: #f5f4ec;
            padding-top: 70px;
        }
        .sidebar {
            position: fixed;
            top: 70px;
            right: 0;
            width: 250px;
            height: calc(100vh - 70px);
            background: white;
            box-shadow: -2px 0 10px rgba(0,0,0,0.1);
            padding: 20px 0;
            overflow-y: auto;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-menu li {
            margin: 5px 0;
        }
        .sidebar-menu a {
            display: block;
            padding: 12px 25px;
            color: #4a4a4a;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #235560;
            color: white;
        }
        .sidebar-menu i {
            margin-left: 10px;
            width: 20px;
            text-align: center;
        }
        .main-content {
            margin-right: 270px;
            padding: 30px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
        }
        .stat-icon.users { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stat-icon.courses { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stat-icon.enrollments { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stat-icon.revenue { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .stat-info h3 {
            margin: 0;
            font-size: 32px;
            font-weight: bold;
            color: #2d4d53;
        }
        .stat-info p {
            margin: 5px 0 0 0;
            color: #666;
            font-size: 14px;
        }
        .panel-custom {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        .panel-custom-header {
            padding: 20px 25px;
            border-bottom: 1px solid #f0f0f0;
        }
        .panel-custom-header h4 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
            color: #2d4d53;
        }
        .panel-custom-body {
            padding: 25px;
        }
        .table-custom {
            width: 100%;
            margin: 0;
        }
        .table-custom th {
            background: #f8f9fa;
            padding: 12px 15px;
            font-weight: bold;
            color: #4a4a4a;
            border: none;
        }
        .table-custom td {
            padding: 12px 15px;
            border-top: 1px solid #f0f0f0;
            color: #666;
        }
        .badge-success {
            background: #4CAF50;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        .navbar-inverse {
            background: #235560;
            border: none;
        }
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            .main-content {
                margin-right: 0;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <nav class="navbar navbar-inverse navbar-fixed-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="navbar-brand" href="#">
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
            <li><a href="index.php" class="active"><i class="fa fa-dashboard"></i> الرئيسية</a></li>
            <li><a href="courses.php"><i class="fa fa-book"></i> إدارة الدورات</a></li>
            <li><a href="users.php"><i class="fa fa-users"></i> إدارة المستخدمين</a></li>
            <li><a href="enrollments.php"><i class="fa fa-list"></i> التسجيلات</a></li>
            <li><a href="transactions.php"><i class="fa fa-money"></i> المعاملات المالية</a></li>
            <li><a href="content.php"><i class="fa fa-video-camera"></i> محتوى الدورات</a></li>
            <li><a href="settings.php"><i class="fa fa-cog"></i> الإعدادات</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2 style="margin-bottom: 30px; color: #2d4d53;"><i class="fa fa-dashboard"></i> لوحة التحكم</h2>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon users">
                    <i class="fa fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo number_format($stats['total_users']); ?></h3>
                    <p>إجمالي الطلاب</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon courses">
                    <i class="fa fa-book"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo number_format($stats['total_courses']); ?></h3>
                    <p>الدورات النشطة</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon enrollments">
                    <i class="fa fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo number_format($stats['total_enrollments']); ?></h3>
                    <p>التسجيلات المكتملة</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon revenue">
                    <i class="fa fa-money"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo formatPrice($stats['total_revenue']); ?></h3>
                    <p>إجمالي الإيرادات</p>
                </div>
            </div>
        </div>

        <!-- Recent Enrollments -->
        <div class="panel-custom">
            <div class="panel-custom-header">
                <h4><i class="fa fa-list"></i> أحدث التسجيلات</h4>
            </div>
            <div class="panel-custom-body">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>الطالب</th>
                            <th>الدورة</th>
                            <th>المبلغ</th>
                            <th>التاريخ</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentEnrollments as $enrollment): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($enrollment['full_name']); ?></strong><br>
                                <small style="color: #999;"><?php echo htmlspecialchars($enrollment['email']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($enrollment['course_title']); ?></td>
                            <td><strong><?php echo formatPrice($enrollment['amount_paid']); ?></strong></td>
                            <td><?php echo date('Y-m-d H:i', strtotime($enrollment['enrolled_at'])); ?></td>
                            <td><span class="badge-success">مكتمل</span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Popular Courses -->
        <div class="panel-custom">
            <div class="panel-custom-header">
                <h4><i class="fa fa-star"></i> الدورات الأكثر شعبية</h4>
            </div>
            <div class="panel-custom-body">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>اسم الدورة</th>
                            <th>المدرب</th>
                            <th>السعر</th>
                            <th>عدد الطلاب</th>
                            <th>التقييم</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($popularCourses as $course): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($course['title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($course['instructor']); ?></td>
                            <td><strong><?php echo formatPrice($course['price']); ?></strong></td>
                            <td><?php echo number_format($course['enrollment_count']); ?> طالب</td>
                            <td>
                                <span style="color: #f4c150;">
                                    <?php echo $course['rating']; ?> <i class="fa fa-star"></i>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="../js/jquery-2.1.1.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
</body>
</html>

