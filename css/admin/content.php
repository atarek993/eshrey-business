<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../auth/login.php');
    exit;
}

$message = '';

// Handle content addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_content') {
    $courseId = (int)$_POST['course_id'];
    $lessonTitle = sanitizeInput($_POST['lesson_title']);
    $videoUrl = sanitizeInput($_POST['video_url']);
    $videoDuration = sanitizeInput($_POST['video_duration']);
    $lessonDescription = sanitizeInput($_POST['lesson_description']);
    $lessonOrder = (int)$_POST['lesson_order'];
    $isPreview = isset($_POST['is_preview']) ? 1 : 0;
    $isWelcome = isset($_POST['is_welcome']) ? 1 : 0;
    
    $stmt = $pdo->prepare("
        INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$courseId, $lessonTitle, $videoUrl, $videoDuration, $lessonDescription, $lessonOrder, $isPreview, $isWelcome]);
    
    setFlashMessage('success', 'تم إضافة الدرس بنجاح');
    header('Location: content.php');
    exit;
}

// Handle content deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM course_content WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    setFlashMessage('success', 'تم حذف الدرس');
    header('Location: content.php');
    exit;
}

// Get all courses for dropdown
$courses = $pdo->query("SELECT id, title FROM courses WHERE status != 'deleted' ORDER BY title")->fetchAll();

// Get selected course
$selectedCourse = $_GET['course_id'] ?? '';

// Get content for selected course
$content = [];
if ($selectedCourse) {
    $stmt = $pdo->prepare("
        SELECT cc.*, c.title as course_title
        FROM course_content cc
        JOIN courses c ON cc.course_id = c.id
        WHERE cc.course_id = ?
        ORDER BY cc.lesson_order, cc.id
    ");
    $stmt->execute([$selectedCourse]);
    $content = $stmt->fetchAll();
}

// Get statistics
$stats = [
    'total_lessons' => $pdo->query("SELECT COUNT(*) FROM course_content")->fetchColumn(),
    'total_courses' => $pdo->query("SELECT COUNT(DISTINCT course_id) FROM course_content")->fetchColumn(),
    'preview_lessons' => $pdo->query("SELECT COUNT(*) FROM course_content WHERE is_preview = 1")->fetchColumn(),
    'welcome_videos' => $pdo->query("SELECT COUNT(*) FROM course_content WHERE is_welcome_video = 1")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>محتوى الدورات - أكاديمية إشترى</title>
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
        
        .content-section {
            background: white; padding: 25px; border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08); margin-bottom: 20px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #235560 0%, #2d6e7c 100%);
            color: white; padding: 12px 25px; border: none;
            border-radius: 8px; cursor: pointer; font-weight: bold;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #1f4148 0%, #235560 100%);
        }
        
        .form-group label {
            font-weight: 600; color: #4a4a4a; margin-bottom: 8px;
        }
        .form-control {
            border: 2px solid #e0e0e0; border-radius: 8px;
            padding: 10px 15px; font-size: 14px;
        }
        .form-control:focus {
            border-color: #235560;
            box-shadow: 0 0 0 3px rgba(35, 85, 96, 0.1);
        }
        
        .lessons-list {
            list-style: none; padding: 0;
        }
        .lesson-item {
            background: #f8f9fa; padding: 15px; border-radius: 8px;
            margin-bottom: 10px; display: flex;
            justify-content: space-between; align-items: center;
        }
        .lesson-info { flex: 1; }
        .lesson-title {
            font-weight: bold; color: #2d4d53; margin-bottom: 5px;
        }
        .lesson-meta {
            font-size: 13px; color: #666;
        }
        .lesson-badges { margin-top: 5px; }
        .badge {
            padding: 3px 10px; border-radius: 12px; font-size: 11px;
            margin-left: 5px; font-weight: bold;
        }
        .badge-preview { background: #e3f2fd; color: #1976d2; }
        .badge-welcome { background: #fff3e0; color: #f57c00; }
        
        .btn-delete {
            background: #f44336; color: white; padding: 8px 15px;
            border: none; border-radius: 6px; cursor: pointer;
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
            <li><a href="transactions.php"><i class="fa fa-money"></i> المعاملات المالية</a></li>
            <li><a href="content.php" class="active"><i class="fa fa-video-camera"></i> محتوى الدورات</a></li>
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
        
        <h2 style="margin-bottom: 30px; color: #2d4d53;">
            <i class="fa fa-video-camera"></i> محتوى الدورات
        </h2>
        
        <!-- Statistics -->
        <div class="stats-row">
            <div class="stat-box">
                <div class="number"><?php echo number_format($stats['total_lessons']); ?></div>
                <div class="label">إجمالي الدروس</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo number_format($stats['total_courses']); ?></div>
                <div class="label">الدورات بمحتوى</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo number_format($stats['preview_lessons']); ?></div>
                <div class="label">دروس المعاينة</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo number_format($stats['welcome_videos']); ?></div>
                <div class="label">فيديوهات ترحيبية</div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <!-- Add New Content -->
                <div class="content-section">
                    <h4 style="margin-top: 0;">إضافة درس جديد</h4>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="add_content">
                        
                        <div class="form-group">
                            <label>الدورة *</label>
                            <select name="course_id" class="form-control" required>
                                <option value="">اختر الدورة</option>
                                <?php foreach ($courses as $course): ?>
                                    <option value="<?php echo $course['id']; ?>"><?php echo htmlspecialchars($course['title']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>عنوان الدرس *</label>
                            <input type="text" name="lesson_title" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label>رابط الفيديو *</label>
                            <input type="text" name="video_url" class="form-control" placeholder="https://..." required>
                        </div>
                        
                        <div class="form-group">
                            <label>مدة الفيديو</label>
                            <input type="text" name="video_duration" class="form-control" placeholder="مثال: 15:30">
                        </div>
                        
                        <div class="form-group">
                            <label>وصف الدرس</label>
                            <textarea name="lesson_description" class="form-control" rows="3"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>الترتيب</label>
                            <input type="number" name="lesson_order" class="form-control" value="0">
                        </div>
                        
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="is_preview"> درس معاينة مجاني
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="is_welcome"> فيديو ترحيبي
                            </label>
                        </div>
                        
                        <button type="submit" class="btn-primary" style="width: 100%;">
                            <i class="fa fa-plus"></i> إضافة الدرس
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="col-md-8">
                <!-- View Content -->
                <div class="content-section">
                    <h4 style="margin-top: 0;">عرض المحتوى</h4>
                    
                    <form method="GET" style="margin-bottom: 20px;">
                        <div class="form-group">
                            <label>اختر الدورة لعرض محتواها</label>
                            <select name="course_id" class="form-control" onchange="this.form.submit()">
                                <option value="">-- اختر دورة --</option>
                                <?php foreach ($courses as $course): ?>
                                    <option value="<?php echo $course['id']; ?>" 
                                        <?php echo $selectedCourse == $course['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($course['title']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </form>
                    
                    <?php if ($selectedCourse && count($content) > 0): ?>
                        <ul class="lessons-list">
                            <?php foreach ($content as $lesson): ?>
                                <li class="lesson-item">
                                    <div class="lesson-info">
                                        <div class="lesson-title">
                                            <?php echo $lesson['lesson_order']; ?>. <?php echo htmlspecialchars($lesson['lesson_title']); ?>
                                        </div>
                                        <div class="lesson-meta">
                                            <i class="fa fa-clock-o"></i> <?php echo $lesson['video_duration'] ?? 'غير محدد'; ?>
                                            <?php if ($lesson['lesson_description']): ?>
                                                <br><?php echo htmlspecialchars(substr($lesson['lesson_description'], 0, 100)); ?>...
                                            <?php endif; ?>
                                        </div>
                                        <div class="lesson-badges">
                                            <?php if ($lesson['is_preview']): ?>
                                                <span class="badge badge-preview">معاينة مجانية</span>
                                            <?php endif; ?>
                                            <?php if ($lesson['is_welcome_video']): ?>
                                                <span class="badge badge-welcome">ترحيبي</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="?course_id=<?php echo $selectedCourse; ?>&delete=<?php echo $lesson['id']; ?>" 
                                           class="btn-delete" 
                                           onclick="return confirm('هل أنت متأكد من حذف هذا الدرس؟')">
                                            <i class="fa fa-trash"></i> حذف
                                        </a>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php elseif ($selectedCourse): ?>
                        <p style="text-align: center; color: #999; padding: 50px;">
                            <i class="fa fa-video-camera" style="font-size: 48px; display: block; margin-bottom: 15px;"></i>
                            لا يوجد محتوى لهذه الدورة بعد
                        </p>
                    <?php else: ?>
                        <p style="text-align: center; color: #999; padding: 50px;">
                            <i class="fa fa-hand-o-up" style="font-size: 48px; display: block; margin-bottom: 15px;"></i>
                            اختر دورة لعرض محتواها
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="../js/jquery-2.1.1.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
</body>
</html>

