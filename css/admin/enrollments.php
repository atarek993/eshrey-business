<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../auth/login.php');
    exit;
}

// Get filter parameters
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';
$course = $_GET['course'] ?? '';

// Build query
$query = "SELECT e.*, 
          u.full_name, u.email, 
          c.title as course_title, c.course_id
          FROM enrollments e
          JOIN users u ON e.user_id = u.id
          JOIN courses c ON e.course_id = c.id
          WHERE 1=1";

$params = [];

if ($search) {
    $query .= " AND (u.full_name LIKE ? OR u.email LIKE ? OR e.transaction_id LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
}

if ($status) {
    $query .= " AND e.payment_status = ?";
    $params[] = $status;
}

if ($course) {
    $query .= " AND e.course_id = ?";
    $params[] = $course;
}

$query .= " ORDER BY e.enrolled_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$enrollments = $stmt->fetchAll();

// Get courses for filter
$courses = $pdo->query("SELECT id, title FROM courses WHERE status != 'deleted' ORDER BY title")->fetchAll();

// Get statistics
$stats = [
    'total' => $pdo->query("SELECT COUNT(*) FROM enrollments")->fetchColumn(),
    'completed' => $pdo->query("SELECT COUNT(*) FROM enrollments WHERE payment_status = 'completed'")->fetchColumn(),
    'pending' => $pdo->query("SELECT COUNT(*) FROM enrollments WHERE payment_status = 'pending'")->fetchColumn(),
    'revenue' => $pdo->query("SELECT SUM(amount_paid) FROM enrollments WHERE payment_status = 'completed'")->fetchColumn() ?? 0,
];
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>التسجيلات - أكاديمية إشترى</title>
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
        
        .stats-row {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 20px; margin-bottom: 30px;
        }
        .stat-box {
            background: white; padding: 20px; border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .stat-box .number {
            font-size: 32px; font-weight: bold; color: #235560;
        }
        .stat-box .label { color: #666; font-size: 14px; }
        
        .filter-section {
            background: white; padding: 20px; border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        .filter-row { display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; }
        .filter-group { flex: 1; min-width: 200px; }
        .filter-group label {
            display: block; margin-bottom: 5px; font-weight: 600; color: #4a4a4a;
        }
        .filter-group input, .filter-group select {
            width: 100%; padding: 10px; border: 2px solid #e0e0e0;
            border-radius: 8px; font-size: 14px;
        }
        .btn-filter {
            padding: 10px 25px; background: #235560; color: white;
            border: none; border-radius: 8px; cursor: pointer;
        }
        .btn-reset {
            padding: 10px 25px; background: #999; color: white;
            border: none; border-radius: 8px; text-decoration: none;
            display: inline-block;
        }
        
        .enrollments-table {
            background: white; border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08); overflow-x: auto;
        }
        .table { margin: 0; min-width: 1000px; }
        .table thead { background: #f8f9fa; }
        .table th {
            padding: 15px; font-weight: bold; color: #4a4a4a;
            border: none; white-space: nowrap;
        }
        .table td {
            padding: 15px; border-top: 1px solid #f0f0f0; vertical-align: middle;
        }
        .badge-status {
            display: inline-block; padding: 5px 12px; border-radius: 20px;
            font-size: 12px; font-weight: bold;
        }
        .badge-completed { background: #e8f5e9; color: #2e7d32; }
        .badge-pending { background: #fff3e0; color: #f57c00; }
        .badge-failed { background: #ffebee; color: #c62828; }
        
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-right: 0; padding: 15px; }
            .stats-row { grid-template-columns: repeat(2, 1fr); }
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
            <li><a href="enrollments.php" class="active"><i class="fa fa-list"></i> التسجيلات</a></li>
            <li><a href="transactions.php"><i class="fa fa-money"></i> المعاملات المالية</a></li>
            <li><a href="content.php"><i class="fa fa-video-camera"></i> محتوى الدورات</a></li>
            <li><a href="settings.php"><i class="fa fa-cog"></i> الإعدادات</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2 style="margin-bottom: 30px; color: #2d4d53;">
            <i class="fa fa-list"></i> التسجيلات في الدورات
        </h2>
        
        <!-- Statistics -->
        <div class="stats-row">
            <div class="stat-box">
                <div class="number"><?php echo number_format($stats['total']); ?></div>
                <div class="label">إجمالي التسجيلات</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo number_format($stats['completed']); ?></div>
                <div class="label">المكتملة</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo number_format($stats['pending']); ?></div>
                <div class="label">قيد الانتظار</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo formatPrice($stats['revenue']); ?></div>
                <div class="label">إجمالي الإيرادات</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-section">
            <form method="GET" action="">
                <div class="filter-row">
                    <div class="filter-group">
                        <label>البحث</label>
                        <input type="text" name="search" placeholder="اسم الطالب، بريد، أو رقم العملية..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="filter-group">
                        <label>الدورة</label>
                        <select name="course">
                            <option value="">جميع الدورات</option>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?php echo $c['id']; ?>" <?php echo $course == $c['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>حالة الدفع</label>
                        <select name="status">
                            <option value="">الكل</option>
                            <option value="completed" <?php echo $status === 'completed' ? 'selected' : ''; ?>>مكتمل</option>
                            <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>قيد الانتظار</option>
                            <option value="failed" <?php echo $status === 'failed' ? 'selected' : ''; ?>>فشل</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-filter"><i class="fa fa-search"></i> بحث</button>
                    <a href="enrollments.php" class="btn-reset"><i class="fa fa-refresh"></i> إعادة تعيين</a>
                </div>
            </form>
        </div>

        <!-- Enrollments Table -->
        <div class="enrollments-table">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>الطالب</th>
                        <th>الدورة</th>
                        <th>المبلغ</th>
                        <th>الحالة</th>
                        <th>طريقة الدفع</th>
                        <th>رقم العملية</th>
                        <th>تاريخ التسجيل</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($enrollments) > 0): ?>
                        <?php foreach ($enrollments as $enrollment): ?>
                        <tr>
                            <td><?php echo $enrollment['id']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($enrollment['full_name']); ?></strong><br>
                                <small style="color: #999;"><?php echo htmlspecialchars($enrollment['email']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($enrollment['course_title']); ?></td>
                            <td><strong><?php echo formatPrice($enrollment['amount_paid']); ?></strong></td>
                            <td>
                                <span class="badge-status badge-<?php echo $enrollment['payment_status']; ?>">
                                    <?php 
                                    $statusLabels = [
                                        'completed' => 'مكتمل',
                                        'pending' => 'قيد الانتظار',
                                        'failed' => 'فشل',
                                        'refunded' => 'مسترد'
                                    ];
                                    echo $statusLabels[$enrollment['payment_status']] ?? $enrollment['payment_status'];
                                    ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($enrollment['payment_method']); ?></td>
                            <td><code><?php echo htmlspecialchars($enrollment['transaction_id']); ?></code></td>
                            <td><?php echo date('Y-m-d H:i', strtotime($enrollment['enrolled_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 50px; color: #999;">
                                <i class="fa fa-inbox" style="font-size: 48px; margin-bottom: 15px;"></i><br>
                                لا توجد تسجيلات
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="../js/jquery-2.1.1.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
</body>
</html>

