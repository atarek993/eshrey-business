<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../auth/login.php');
    exit;
}

// Handle course actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'delete' && isset($_POST['course_id'])) {
        $stmt = $pdo->prepare("UPDATE courses SET status = 'deleted' WHERE id = ?");
        $stmt->execute([$_POST['course_id']]);
        setFlashMessage('success', 'تم حذف الدورة بنجاح');
        header('Location: courses.php');
        exit;
    }
    
    if ($action === 'toggle_status' && isset($_POST['course_id'])) {
        $stmt = $pdo->prepare("UPDATE courses SET status = IF(status = 'active', 'inactive', 'active') WHERE id = ?");
        $stmt->execute([$_POST['course_id']]);
        setFlashMessage('success', 'تم تحديث حالة الدورة');
        header('Location: courses.php');
        exit;
    }
}

// Get all courses
$courses = $pdo->query("
    SELECT c.*, 
           COUNT(DISTINCT e.id) as enrollments_count,
           SUM(CASE WHEN e.payment_status = 'completed' THEN e.amount_paid ELSE 0 END) as total_revenue
    FROM courses c
    LEFT JOIN enrollments e ON c.id = e.course_id
    WHERE c.status != 'deleted'
    GROUP BY c.id
    ORDER BY c.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إدارة الدورات - أكاديمية إشترى</title>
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
        .navbar-inverse {
            background: #235560;
            border: none;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .page-header h2 {
            margin: 0;
            color: #2d4d53;
        }
        .btn-add-course {
            background: linear-gradient(135deg, #235560 0%, #2d6e7c 100%);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-add-course:hover {
            background: linear-gradient(135deg, #1f4148 0%, #235560 100%);
            color: white;
            text-decoration: none;
            transform: translateY(-2px);
        }
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .course-card-admin {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }
        .course-card-admin:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .course-card-admin img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .course-card-content {
            padding: 20px;
        }
        .course-title {
            font-size: 18px;
            font-weight: bold;
            color: #2d4d53;
            margin: 0 0 10px 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .course-meta {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 13px;
            color: #666;
        }
        .course-stats {
            display: flex;
            justify-content: space-between;
            padding-top: 15px;
            border-top: 1px solid #f0f0f0;
            margin-bottom: 15px;
        }
        .stat-item {
            text-align: center;
        }
        .stat-item .value {
            font-size: 18px;
            font-weight: bold;
            color: #235560;
            display: block;
        }
        .stat-item .label {
            font-size: 12px;
            color: #999;
        }
        .course-actions {
            display: flex;
            gap: 8px;
        }
        .btn-action {
            flex: 1;
            padding: 8px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-edit {
            background: #2196F3;
            color: white;
        }
        .btn-edit:hover {
            background: #1976D2;
        }
        .btn-toggle {
            background: #FF9800;
            color: white;
        }
        .btn-toggle:hover {
            background: #F57C00;
        }
        .btn-delete {
            background: #f44336;
            color: white;
        }
        .btn-delete:hover {
            background: #da190b;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-active {
            background: #4CAF50;
            color: white;
        }
        .status-inactive {
            background: #999;
            color: white;
        }
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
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
            <li><a href="courses.php" class="active"><i class="fa fa-book"></i> إدارة الدورات</a></li>
            <li><a href="users.php"><i class="fa fa-users"></i> إدارة المستخدمين</a></li>
            <li><a href="enrollments.php"><i class="fa fa-list"></i> التسجيلات</a></li>
            <li><a href="transactions.php"><i class="fa fa-money"></i> المعاملات المالية</a></li>
            <li><a href="content.php"><i class="fa fa-video-camera"></i> محتوى الدورات</a></li>
            <li><a href="settings.php"><i class="fa fa-cog"></i> الإعدادات</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <?php if (isset($_SESSION['flash_message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['flash_type']; ?>">
                <?php 
                echo $_SESSION['flash_message'];
                unset($_SESSION['flash_message'], $_SESSION['flash_type']);
                ?>
            </div>
        <?php endif; ?>
        
        <div class="page-header">
            <h2><i class="fa fa-book"></i> إدارة الدورات (<?php echo count($courses); ?>)</h2>
            <a href="course_edit.php" class="btn-add-course">
                <i class="fa fa-plus"></i> إضافة دورة جديدة
            </a>
        </div>
        
        <div class="courses-grid">
            <?php foreach ($courses as $course): ?>
            <div class="course-card-admin">
                <img src="../<?php echo htmlspecialchars($course['image']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>">
                <div class="course-card-content">
                    <span class="status-badge status-<?php echo $course['status']; ?>">
                        <?php echo $course['status'] === 'active' ? 'نشط' : 'غير نشط'; ?>
                    </span>
                    <h3 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h3>
                    <div class="course-meta">
                        <span><i class="fa fa-user"></i> <?php echo htmlspecialchars($course['instructor']); ?></span>
                        <span><i class="fa fa-star"></i> <?php echo $course['rating']; ?></span>
                    </div>
                    
                    <div class="course-stats">
                        <div class="stat-item">
                            <span class="value"><?php echo formatPrice($course['price']); ?></span>
                            <span class="label">السعر</span>
                        </div>
                        <div class="stat-item">
                            <span class="value"><?php echo number_format($course['enrollments_count']); ?></span>
                            <span class="label">الطلاب</span>
                        </div>
                        <div class="stat-item">
                            <span class="value"><?php echo formatPrice($course['total_revenue'] ?? 0); ?></span>
                            <span class="label">الإيرادات</span>
                        </div>
                    </div>
                    
                    <div class="course-actions">
                        <a href="course_edit.php?id=<?php echo $course['id']; ?>" class="btn-action btn-edit">
                            <i class="fa fa-edit"></i> تعديل
                        </a>
                        <form method="POST" style="flex: 1; margin: 0;" onsubmit="return confirm('هل أنت متأكد؟')">
                            <input type="hidden" name="action" value="toggle_status">
                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                            <button type="submit" class="btn-action btn-toggle" style="width: 100%;">
                                <i class="fa fa-power-off"></i> تبديل
                            </button>
                        </form>
                        <form method="POST" style="flex: 1; margin: 0;" onsubmit="return confirm('هل أنت متأكد من حذف هذه الدورة؟')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                            <button type="submit" class="btn-action btn-delete" style="width: 100%;">
                                <i class="fa fa-trash"></i> حذف
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="../js/jquery-2.1.1.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
</body>
</html>

