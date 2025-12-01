<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../auth/login.php');
    exit;
}

// Handle user actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'toggle_status' && isset($_POST['user_id'])) {
        $stmt = $pdo->prepare("UPDATE users SET status = IF(status = 'active', 'inactive', 'active') WHERE id = ?");
        $stmt->execute([$_POST['user_id']]);
        setFlashMessage('success', 'تم تحديث حالة المستخدم');
        header('Location: users.php');
        exit;
    }
    
    if ($action === 'change_role' && isset($_POST['user_id']) && isset($_POST['new_role'])) {
        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->execute([$_POST['new_role'], $_POST['user_id']]);
        setFlashMessage('success', 'تم تحديث صلاحيات المستخدم');
        header('Location: users.php');
        exit;
    }
}

// Get filter parameters
$search = $_GET['search'] ?? '';
$role = $_GET['role'] ?? '';
$status = $_GET['status'] ?? '';

// Build query
$query = "SELECT u.*, 
          COUNT(DISTINCT e.id) as enrollments_count,
          SUM(CASE WHEN e.payment_status = 'completed' THEN e.amount_paid ELSE 0 END) as total_spent
          FROM users u
          LEFT JOIN enrollments e ON u.id = e.user_id
          WHERE 1=1";

$params = [];

if ($search) {
    $query .= " AND (u.full_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
}

if ($role) {
    $query .= " AND u.role = ?";
    $params[] = $role;
}

if ($status) {
    $query .= " AND u.status = ?";
    $params[] = $status;
}

$query .= " GROUP BY u.id ORDER BY u.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll();

// Get statistics
$stats = [
    'total' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'students' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn(),
    'admins' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn(),
    'active' => $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إدارة المستخدمين - أكاديمية إشترى</title>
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
        
        .page-header {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 30px;
        }
        .page-header h2 { margin: 0; color: #2d4d53; }
        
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
        .filter-row { display: flex; gap: 15px; align-items: flex-end; }
        .filter-group { flex: 1; }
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
            border: none; border-radius: 8px; cursor: pointer;
        }
        
        .users-table {
            background: white; border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08); overflow: hidden;
        }
        .table { margin: 0; }
        .table thead { background: #f8f9fa; }
        .table th {
            padding: 15px; font-weight: bold; color: #4a4a4a;
            border: none; white-space: nowrap;
        }
        .table td {
            padding: 15px; border-top: 1px solid #f0f0f0; vertical-align: middle;
        }
        .badge-role {
            display: inline-block; padding: 5px 12px; border-radius: 20px;
            font-size: 12px; font-weight: bold;
        }
        .badge-student { background: #e3f2fd; color: #1976d2; }
        .badge-admin { background: #fff3e0; color: #f57c00; }
        .badge-status {
            display: inline-block; padding: 5px 12px; border-radius: 20px;
            font-size: 12px; font-weight: bold;
        }
        .badge-active { background: #e8f5e9; color: #2e7d32; }
        .badge-inactive { background: #ffebee; color: #c62828; }
        
        .action-btns { display: flex; gap: 5px; }
        .btn-sm {
            padding: 5px 12px; border: none; border-radius: 6px;
            font-size: 12px; cursor: pointer; transition: all 0.3s;
        }
        .btn-info { background: #2196F3; color: white; }
        .btn-warning { background: #FF9800; color: white; }
        .btn-danger { background: #f44336; color: white; }
        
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
            <li><a href="users.php" class="active"><i class="fa fa-users"></i> إدارة المستخدمين</a></li>
            <li><a href="enrollments.php"><i class="fa fa-list"></i> التسجيلات</a></li>
            <li><a href="transactions.php"><i class="fa fa-money"></i> المعاملات المالية</a></li>
            <li><a href="content.php"><i class="fa fa-video-camera"></i> محتوى الدورات</a></li>
            <li><a href="settings.php"><i class="fa fa-cog"></i> الإعدادات</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <?php $flash = getFlashMessage(); if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?>" style="padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <?php echo $flash['message']; ?>
            </div>
        <?php endif; ?>
        
        <div class="page-header">
            <h2><i class="fa fa-users"></i> إدارة المستخدمين</h2>
        </div>
        
        <!-- Statistics -->
        <div class="stats-row">
            <div class="stat-box">
                <div class="number"><?php echo number_format($stats['total']); ?></div>
                <div class="label">إجمالي المستخدمين</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo number_format($stats['students']); ?></div>
                <div class="label">الطلاب</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo number_format($stats['admins']); ?></div>
                <div class="label">المدراء</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo number_format($stats['active']); ?></div>
                <div class="label">النشطون</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-section">
            <form method="GET" action="">
                <div class="filter-row">
                    <div class="filter-group">
                        <label>البحث</label>
                        <input type="text" name="search" placeholder="اسم، بريد، أو رقم هاتف..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="filter-group">
                        <label>الدور</label>
                        <select name="role">
                            <option value="">الكل</option>
                            <option value="student" <?php echo $role === 'student' ? 'selected' : ''; ?>>طالب</option>
                            <option value="admin" <?php echo $role === 'admin' ? 'selected' : ''; ?>>مدير</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>الحالة</label>
                        <select name="status">
                            <option value="">الكل</option>
                            <option value="active" <?php echo $status === 'active' ? 'selected' : ''; ?>>نشط</option>
                            <option value="inactive" <?php echo $status === 'inactive' ? 'selected' : ''; ?>>غير نشط</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-filter"><i class="fa fa-search"></i> بحث</button>
                    <a href="users.php" class="btn-reset"><i class="fa fa-refresh"></i> إعادة تعيين</a>
                </div>
            </form>
        </div>

        <!-- Users Table -->
        <div class="users-table">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>الهاتف</th>
                        <th>الدور</th>
                        <th>الحالة</th>
                        <th>التسجيلات</th>
                        <th>الإنفاق</th>
                        <th>تاريخ الانضمام</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($user['full_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone'] ?? '-'); ?></td>
                        <td>
                            <span class="badge-role badge-<?php echo $user['role']; ?>">
                                <?php echo $user['role'] === 'admin' ? 'مدير' : 'طالب'; ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge-status badge-<?php echo $user['status']; ?>">
                                <?php echo $user['status'] === 'active' ? 'نشط' : 'غير نشط'; ?>
                            </span>
                        </td>
                        <td><?php echo number_format($user['enrollments_count']); ?></td>
                        <td><?php echo formatPrice($user['total_spent'] ?? 0); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                        <td>
                            <div class="action-btns">
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" class="btn-sm btn-warning" title="تبديل الحالة">
                                        <i class="fa fa-power-off"></i>
                                    </button>
                                </form>
                                <?php if ($user['role'] === 'student' && $_SESSION['user_id'] !== $user['id']): ?>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('هل تريد ترقية هذا المستخدم إلى مدير؟')">
                                    <input type="hidden" name="action" value="change_role">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <input type="hidden" name="new_role" value="admin">
                                    <button type="submit" class="btn-sm btn-info" title="جعله مدير">
                                        <i class="fa fa-user-plus"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="../js/jquery-2.1.1.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
</body>
</html>

