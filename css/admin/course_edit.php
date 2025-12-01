<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../auth/login.php');
    exit;
}

$courseId = $_GET['id'] ?? null;
$course = null;
$isEdit = false;
$whatYouLearnArray = [];
$requirementsArray = [];

// If editing, load course data
if ($courseId) {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$courseId]);
    $course = $stmt->fetch();
    $isEdit = true;
    
    // Parse JSON fields
    if ($course && !empty($course['what_you_learn'])) {
        $whatYouLearnArray = json_decode($course['what_you_learn'], true) ?: [];
    }
    if ($course && !empty($course['requirements'])) {
        $requirementsArray = json_decode($course['requirements'], true) ?: [];
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'course_id' => sanitizeInput($_POST['course_id']),
        'title' => sanitizeInput($_POST['title']),
        'subtitle' => sanitizeInput($_POST['subtitle']),
        'description' => sanitizeInput($_POST['description']),
        'instructor' => sanitizeInput($_POST['instructor']),
        'instructor_bio' => sanitizeInput($_POST['instructor_bio'] ?? ''),
        'duration' => sanitizeInput($_POST['duration']),
        'lessons_count' => (int)$_POST['lessons_count'],
        'level' => sanitizeInput($_POST['level']),
        'language' => sanitizeInput($_POST['language']),
        'price' => (float)$_POST['price'],
        'original_price' => (float)($_POST['original_price'] ?? 0),
        'rating' => (float)$_POST['rating'],
        'reviews_count' => (int)$_POST['reviews_count'],
        'category' => sanitizeInput($_POST['category']),
        'status' => sanitizeInput($_POST['status']),
    ];
    
    // Handle what_you_learn (array to JSON)
    $whatYouLearn = [];
    if (!empty($_POST['what_you_learn'])) {
        $whatYouLearn = array_filter(array_map('trim', $_POST['what_you_learn']));
    }
    $data['what_you_learn'] = json_encode($whatYouLearn, JSON_UNESCAPED_UNICODE);
    
    // Handle requirements (array to JSON)
    $requirements = [];
    if (!empty($_POST['requirements'])) {
        $requirements = array_filter(array_map('trim', $_POST['requirements']));
    }
    $data['requirements'] = json_encode($requirements, JSON_UNESCAPED_UNICODE);
    
    // Handle image upload
    $imagePath = $course['image'] ?? 'images/course-placeholder.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../images/courses/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid('course_') . '.' . $extension;
        $uploadPath = $uploadDir . $filename;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
            $imagePath = 'images/courses/' . $filename;
        }
    }
    
    $data['image'] = $imagePath;
    
    try {
        if ($isEdit) {
            // Update existing course
            $stmt = $pdo->prepare("
                UPDATE courses SET
                    course_id = ?, title = ?, subtitle = ?, description = ?,
                    instructor = ?, instructor_bio = ?, duration = ?, lessons_count = ?, level = ?,
                    language = ?, price = ?, original_price = ?, rating = ?,
                    reviews_count = ?, category = ?, what_you_learn = ?, requirements = ?,
                    image = ?, status = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([
                $data['course_id'], $data['title'], $data['subtitle'], $data['description'],
                $data['instructor'], $data['instructor_bio'], $data['duration'], $data['lessons_count'], $data['level'],
                $data['language'], $data['price'], $data['original_price'], $data['rating'],
                $data['reviews_count'], $data['category'], $data['what_you_learn'], $data['requirements'],
                $data['image'], $data['status'], $courseId
            ]);
            setFlashMessage('success', 'تم تحديث الدورة بنجاح');
        } else {
            // Insert new course
            $stmt = $pdo->prepare("
                INSERT INTO courses (
                    course_id, title, subtitle, description, instructor, instructor_bio, duration,
                    lessons_count, level, language, price, original_price, rating,
                    reviews_count, category, what_you_learn, requirements, image, status, created_at, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
            ");
            $stmt->execute([
                $data['course_id'], $data['title'], $data['subtitle'], $data['description'],
                $data['instructor'], $data['instructor_bio'], $data['duration'], $data['lessons_count'], $data['level'],
                $data['language'], $data['price'], $data['original_price'], $data['rating'],
                $data['reviews_count'], $data['category'], $data['what_you_learn'], $data['requirements'],
                $data['image'], $data['status']
            ]);
            setFlashMessage('success', 'تم إضافة الدورة بنجاح');
        }
        
        header('Location: courses.php');
        exit;
    } catch (Exception $e) {
        $error = 'حدث خطأ أثناء حفظ الدورة: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $isEdit ? 'تعديل' : 'إضافة'; ?> دورة - أكاديمية إشترى</title>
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
        .main-content {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .navbar-inverse {
            background: #235560;
            border: none;
        }
        .form-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .form-card h2 {
            color: #2d4d53;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        .form-group label {
            font-weight: bold;
            color: #4a4a4a;
            margin-bottom: 8px;
        }
        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #235560;
            box-shadow: 0 0 0 3px rgba(35, 85, 96, 0.1);
        }
        textarea.form-control {
            min-height: 120px;
        }
        .btn-submit {
            background: linear-gradient(135deg, #235560 0%, #2d6e7c 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
            background: linear-gradient(135deg, #1f4148 0%, #235560 100%);
            transform: translateY(-2px);
        }
        .btn-cancel {
            background: white;
            color: #666;
            padding: 15px 40px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-cancel:hover {
            background: #f8f8f8;
            text-decoration: none;
        }
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid #f0f0f0;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .image-preview {
            margin-top: 15px;
            max-width: 300px;
        }
        .image-preview img {
            width: 100%;
            border-radius: 8px;
            border: 2px solid #e0e0e0;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .dynamic-field-row {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
            align-items: center;
        }
        .dynamic-field-row .form-control {
            flex: 1;
        }
        .btn-remove-field {
            background: #f44336;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        .btn-remove-field:hover {
            background: #da190b;
        }
        .btn-add-field {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s ease;
        }
        .btn-add-field:hover {
            background: #45a049;
        }
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            .form-actions {
                flex-direction: column;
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

    <div class="main-content">
        <div class="form-card">
            <h2>
                <i class="fa fa-<?php echo $isEdit ? 'edit' : 'plus'; ?>"></i>
                <?php echo $isEdit ? 'تعديل' : 'إضافة'; ?> دورة
            </h2>
            
            <?php if (isset($error)): ?>
                <div class="alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label>معرف الدورة (Course ID) <span style="color: red;">*</span></label>
                        <input type="text" name="course_id" class="form-control" value="<?php echo $course['course_id'] ?? ''; ?>" required>
                        <small style="color: #999;">مثال: digital-marketing</small>
                    </div>
                    
                    <div class="form-group">
                        <label>الحالة <span style="color: red;">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="active" <?php echo ($course['status'] ?? '') === 'active' ? 'selected' : ''; ?>>نشط</option>
                            <option value="inactive" <?php echo ($course['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>غير نشط</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>عنوان الدورة <span style="color: red;">*</span></label>
                    <input type="text" name="title" class="form-control" value="<?php echo $course['title'] ?? ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>العنوان الفرعي</label>
                    <input type="text" name="subtitle" class="form-control" value="<?php echo $course['subtitle'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>الوصف <span style="color: red;">*</span></label>
                    <textarea name="description" class="form-control" required><?php echo $course['description'] ?? ''; ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>المدرب <span style="color: red;">*</span></label>
                        <input type="text" name="instructor" class="form-control" value="<?php echo $course['instructor'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>التصنيف</label>
                        <input type="text" name="category" class="form-control" value="<?php echo $course['category'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>المدة <span style="color: red;">*</span></label>
                        <input type="text" name="duration" class="form-control" value="<?php echo $course['duration'] ?? ''; ?>" placeholder="مثال: 10 ساعات" required>
                    </div>
                    
                    <div class="form-group">
                        <label>عدد الدروس <span style="color: red;">*</span></label>
                        <input type="number" name="lessons_count" class="form-control" value="<?php echo $course['lessons_count'] ?? ''; ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>المستوى <span style="color: red;">*</span></label>
                        <select name="level" class="form-control" required>
                            <option value="مبتدئ" <?php echo ($course['level'] ?? '') === 'مبتدئ' ? 'selected' : ''; ?>>مبتدئ</option>
                            <option value="متوسط" <?php echo ($course['level'] ?? '') === 'متوسط' ? 'selected' : ''; ?>>متوسط</option>
                            <option value="متقدم" <?php echo ($course['level'] ?? '') === 'متقدم' ? 'selected' : ''; ?>>متقدم</option>
                            <option value="جميع المستويات" <?php echo ($course['level'] ?? '') === 'جميع المستويات' ? 'selected' : ''; ?>>جميع المستويات</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>اللغة <span style="color: red;">*</span></label>
                        <select name="language" class="form-control" required>
                            <option value="العربية" <?php echo ($course['language'] ?? '') === 'العربية' ? 'selected' : ''; ?>>العربية</option>
                            <option value="الإنجليزية" <?php echo ($course['language'] ?? '') === 'الإنجليزية' ? 'selected' : ''; ?>>الإنجليزية</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>السعر (جنيه مصري) <span style="color: red;">*</span></label>
                        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $course['price'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>السعر الأصلي (قبل الخصم)</label>
                        <input type="number" step="0.01" name="original_price" class="form-control" value="<?php echo $course['original_price'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>التقييم <span style="color: red;">*</span></label>
                        <input type="number" step="0.1" min="0" max="5" name="rating" class="form-control" value="<?php echo $course['rating'] ?? '4.5'; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>عدد التقييمات</label>
                        <input type="number" name="reviews_count" class="form-control" value="<?php echo $course['reviews_count'] ?? '0'; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>السيرة الذاتية للمدرب</label>
                    <textarea name="instructor_bio" class="form-control" rows="2" placeholder="مثال: خبير تسويق رقمي بخبرة 10+ سنوات..."><?php echo $course['instructor_bio'] ?? ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>ماذا ستتعلم (What You'll Learn)</label>
                    <div id="what-you-learn-container">
                        <?php if (!empty($whatYouLearnArray)): ?>
                            <?php foreach ($whatYouLearnArray as $index => $item): ?>
                                <div class="dynamic-field-row">
                                    <input type="text" name="what_you_learn[]" class="form-control" value="<?php echo htmlspecialchars($item); ?>" placeholder="مثال: بناء هوية رقمية متكاملة">
                                    <button type="button" class="btn-remove-field" onclick="removeField(this)">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="dynamic-field-row">
                                <input type="text" name="what_you_learn[]" class="form-control" placeholder="مثال: بناء هوية رقمية متكاملة">
                                <button type="button" class="btn-remove-field" onclick="removeField(this)">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn-add-field" onclick="addWhatYouLearnField()">
                        <i class="fa fa-plus"></i> إضافة نقطة جديدة
                    </button>
                </div>
                
                <div class="form-group">
                    <label>المتطلبات (Requirements)</label>
                    <div id="requirements-container">
                        <?php if (!empty($requirementsArray)): ?>
                            <?php foreach ($requirementsArray as $index => $item): ?>
                                <div class="dynamic-field-row">
                                    <input type="text" name="requirements[]" class="form-control" value="<?php echo htmlspecialchars($item); ?>" placeholder="مثال: لا توجد متطلبات مسبقة">
                                    <button type="button" class="btn-remove-field" onclick="removeField(this)">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="dynamic-field-row">
                                <input type="text" name="requirements[]" class="form-control" placeholder="مثال: لا توجد متطلبات مسبقة">
                                <button type="button" class="btn-remove-field" onclick="removeField(this)">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn-add-field" onclick="addRequirementField()">
                        <i class="fa fa-plus"></i> إضافة متطلب جديد
                    </button>
                </div>
                
                <div class="form-group">
                    <label>صورة الدورة</label>
                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this)">
                    <?php if ($course && $course['image']): ?>
                        <div class="image-preview">
                            <img src="../<?php echo htmlspecialchars($course['image']); ?>" alt="Preview" id="image-preview">
                        </div>
                    <?php else: ?>
                        <div class="image-preview" id="preview-container" style="display: none;">
                            <img src="" alt="Preview" id="image-preview">
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="fa fa-save"></i> <?php echo $isEdit ? 'حفظ التعديلات' : 'إضافة الدورة'; ?>
                    </button>
                    <a href="courses.php" class="btn-cancel">
                        <i class="fa fa-times"></i> إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="../js/jquery-2.1.1.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('image-preview').src = e.target.result;
                    document.getElementById('preview-container').style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function addWhatYouLearnField() {
            const container = document.getElementById('what-you-learn-container');
            const newField = document.createElement('div');
            newField.className = 'dynamic-field-row';
            newField.innerHTML = `
                <input type="text" name="what_you_learn[]" class="form-control" placeholder="مثال: بناء هوية رقمية متكاملة">
                <button type="button" class="btn-remove-field" onclick="removeField(this)">
                    <i class="fa fa-times"></i>
                </button>
            `;
            container.appendChild(newField);
        }
        
        function addRequirementField() {
            const container = document.getElementById('requirements-container');
            const newField = document.createElement('div');
            newField.className = 'dynamic-field-row';
            newField.innerHTML = `
                <input type="text" name="requirements[]" class="form-control" placeholder="مثال: لا توجد متطلبات مسبقة">
                <button type="button" class="btn-remove-field" onclick="removeField(this)">
                    <i class="fa fa-times"></i>
                </button>
            `;
            container.appendChild(newField);
        }
        
        function removeField(button) {
            const row = button.parentElement;
            const container = row.parentElement;
            // Keep at least one field
            if (container.children.length > 1) {
                row.remove();
            } else {
                alert('يجب أن يكون هناك حقل واحد على الأقل');
            }
        }
    </script>
</body>
</html>

