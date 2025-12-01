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
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

// Build query
$query = "SELECT t.*, 
          e.user_id, e.course_id,
          u.full_name, u.email,
          c.title as course_title
          FROM transactions t
          JOIN enrollments e ON t.enrollment_id = e.id
          JOIN users u ON e.user_id = u.id
          JOIN courses c ON e.course_id = c.id
          WHERE 1=1";

$params = [];

if ($search) {
    $query .= " AND (t.transaction_ref LIKE ? OR t.gateway_order_id LIKE ? OR u.full_name LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
}

if ($status) {
    $query .= " AND t.status = ?";
    $params[] = $status;
}

if ($date_from) {
    $query .= " AND DATE(t.created_at) >= ?";
    $params[] = $date_from;
}

if ($date_to) {
    $query .= " AND DATE(t.created_at) <= ?";
    $params[] = $date_to;
}

$query .= " ORDER BY t.created_at DESC LIMIT 500";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

// Get statistics
$stats = [
    'total' => $pdo->query("SELECT COUNT(*) FROM transactions")->fetchColumn(),
    'success' => $pdo->query("SELECT COUNT(*) FROM transactions WHERE status = 'success'")->fetchColumn(),
    'failed' => $pdo->query("SELECT COUNT(*) FROM transactions WHERE status = 'failed'")->fetchColumn(),
    'total_amount' => $pdo->query("SELECT SUM(amount) FROM transactions WHERE status = 'success'")->fetchColumn() ?? 0,
];
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>المعاملات المالية - أكاديمية إشترى</title>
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
        .filter-group { flex: 1; min-width: 180px; }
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
        .btn-export {
            padding: 10px 25px; background: #4CAF50; color: white;
            border: none; border-radius: 8px; cursor: pointer;
            margin-bottom: 20px;
        }
        
        .transactions-table {
            background: white; border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08); overflow-x: auto;
        }
        .table { margin: 0; min-width: 1200px; }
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
        .badge-success { background: #e8f5e9; color: #2e7d32; }
        .badge-pending { background: #fff3e0; color: #f57c00; }
        .badge-failed { background: #ffebee; color: #c62828; }
        
        .transaction-details {
            font-size: 12px;
            color: #666;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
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
            <li><a href="enrollments.php"><i class="fa fa-list"></i> التسجيلات</a></li>
            <li><a href="transactions.php" class="active"><i class="fa fa-money"></i> المعاملات المالية</a></li>
            <li><a href="content.php"><i class="fa fa-video-camera"></i> محتوى الدورات</a></li>
            <li><a href="settings.php"><i class="fa fa-cog"></i> الإعدادات</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2 style="margin-bottom: 30px; color: #2d4d53;">
            <i class="fa fa-money"></i> المعاملات المالية
        </h2>
        
        <!-- Statistics -->
        <div class="stats-row">
            <div class="stat-box">
                <div class="number"><?php echo number_format($stats['total']); ?></div>
                <div class="label">إجمالي المعاملات</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo number_format($stats['success']); ?></div>
                <div class="label">الناجحة</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo number_format($stats['failed']); ?></div>
                <div class="label">الفاشلة</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo formatPrice($stats['total_amount']); ?></div>
                <div class="label">إجمالي المبلغ</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-section">
            <form method="GET" action="">
                <div class="filter-row">
                    <div class="filter-group">
                        <label>البحث</label>
                        <input type="text" name="search" placeholder="رقم المعاملة أو اسم العميل..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="filter-group">
                        <label>الحالة</label>
                        <select name="status">
                            <option value="">الكل</option>
                            <option value="success" <?php echo $status === 'success' ? 'selected' : ''; ?>>ناجح</option>
                            <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>قيد المعالجة</option>
                            <option value="failed" <?php echo $status === 'failed' ? 'selected' : ''; ?>>فشل</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>من تاريخ</label>
                        <input type="date" name="date_from" value="<?php echo htmlspecialchars($date_from); ?>">
                    </div>
                    <div class="filter-group">
                        <label>إلى تاريخ</label>
                        <input type="date" name="date_to" value="<?php echo htmlspecialchars($date_to); ?>">
                    </div>
                    <button type="submit" class="btn-filter"><i class="fa fa-search"></i> بحث</button>
                    <a href="transactions.php" class="btn-reset"><i class="fa fa-refresh"></i> إعادة تعيين</a>
                </div>
            </form>
        </div>

        <!-- Export Button -->
        <button class="btn-export" onclick="exportToCSV()">
            <i class="fa fa-download"></i> تصدير إلى Excel
        </button>

        <!-- Transactions Table -->
        <div class="transactions-table">
            <table class="table" id="transactionsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>رقم المعاملة</th>
                        <th>العميل</th>
                        <th>الدورة</th>
                        <th>المبلغ</th>
                        <th>البوابة</th>
                        <th>رقم البوابة</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($transactions) > 0): ?>
                        <?php foreach ($transactions as $transaction): ?>
                        <tr>
                            <td><?php echo $transaction['id']; ?></td>
                            <td><code><?php echo htmlspecialchars($transaction['transaction_ref']); ?></code></td>
                            <td>
                                <strong><?php echo htmlspecialchars($transaction['full_name']); ?></strong><br>
                                <small style="color: #999;"><?php echo htmlspecialchars($transaction['email']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($transaction['course_title']); ?></td>
                            <td><strong><?php echo formatPrice($transaction['amount']); ?></strong></td>
                            <td><?php echo htmlspecialchars($transaction['gateway']); ?></td>
                            <td>
                                <?php if ($transaction['gateway_order_id']): ?>
                                    <code><?php echo htmlspecialchars($transaction['gateway_order_id']); ?></code>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge-status badge-<?php echo $transaction['status']; ?>">
                                    <?php 
                                    $statusLabels = [
                                        'success' => 'ناجح',
                                        'pending' => 'قيد المعالجة',
                                        'failed' => 'فشل'
                                    ];
                                    echo $statusLabels[$transaction['status']] ?? $transaction['status'];
                                    ?>
                                </span>
                            </td>
                            <td>
                                <?php echo date('Y-m-d', strtotime($transaction['created_at'])); ?><br>
                                <small style="color: #999;"><?php echo date('H:i', strtotime($transaction['created_at'])); ?></small>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 50px; color: #999;">
                                <i class="fa fa-inbox" style="font-size: 48px; margin-bottom: 15px;"></i><br>
                                لا توجد معاملات
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="../js/jquery-2.1.1.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script>
        function exportToCSV() {
            var table = document.getElementById('transactionsTable');
            var csv = [];
            
            // Headers
            var headers = [];
            var headerCells = table.querySelectorAll('thead th');
            for (var i = 0; i < headerCells.length; i++) {
                headers.push(headerCells[i].textContent.trim());
            }
            csv.push(headers.join(','));
            
            // Data rows
            var rows = table.querySelectorAll('tbody tr');
            for (var i = 0; i < rows.length; i++) {
                var row = [];
                var cells = rows[i].querySelectorAll('td');
                for (var j = 0; j < cells.length; j++) {
                    row.push('"' + cells[j].textContent.trim().replace(/"/g, '""') + '"');
                }
                if (row.length > 0) {
                    csv.push(row.join(','));
                }
            }
            
            // Download
            var csvContent = '\uFEFF' + csv.join('\n'); // UTF-8 BOM for Excel
            var blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            var link = document.createElement('a');
            var url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', 'transactions_' + new Date().getTime() + '.csv');
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    </script>
</body>
</html>

