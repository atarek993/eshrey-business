<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Get course ID from URL
$courseId = isset($_GET['id']) ? $_GET['id'] : '';

// Fetch course from database
$course = null;
$courseSections = [];
$instructorCourseCount = 0;

if ($courseId) {
    try {
        $stmt = $pdo->prepare("
            SELECT 
                *
            FROM courses 
            WHERE course_id = ? AND status = 'active'
        ");
        $stmt->execute([$courseId]);
        $course = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($course) {
            // Get course sections with lessons
            $stmt = $pdo->prepare("
                SELECT 
                    cs.id as section_id,
                    cs.section_name,
                    cs.section_order,
                    cc.id as lesson_id,
                    cc.lesson_title,
                    cc.lesson_order
                FROM course_sections cs
                LEFT JOIN course_content cc ON cc.section_id = cs.id
                WHERE cs.course_id = ?
                ORDER BY cs.section_order, cc.lesson_order
            ");
            $stmt->execute([$course['id']]);
            $sectionData = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Organize sections and lessons
            $tempSections = [];
            foreach ($sectionData as $row) {
                $sectionId = $row['section_id'];
                if (!isset($tempSections[$sectionId])) {
                    $tempSections[$sectionId] = [
                        'section' => $row['section_name'],
                        'lessons' => []
                    ];
                }
                if ($row['lesson_id']) {
                    $tempSections[$sectionId]['lessons'][] = $row['lesson_title'];
                }
            }
            $courseSections = array_values($tempSections);
            
            // If no sections, get lessons directly
            if (empty($courseSections)) {
                $stmt = $pdo->prepare("
                    SELECT lesson_title
                    FROM course_content
                    WHERE course_id = ? AND is_welcome_video = 0
                    ORDER BY lesson_order
                ");
                $stmt->execute([$course['id']]);
                $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (!empty($lessons)) {
                    $courseSections = [
                        [
                            'section' => 'محتوى الدورة',
                            'lessons' => array_column($lessons, 'lesson_title')
                        ]
                    ];
                }
            }
            
            // Get instructor's total courses
            $stmt = $pdo->prepare("
                SELECT COUNT(DISTINCT id) as total
                FROM courses
                WHERE instructor = ? AND status = 'active'
            ");
            $stmt->execute([$course['instructor']]);
            $result = $stmt->fetch();
            $instructorCourseCount = $result['total'] ?? 1;
        }
    } catch (Exception $e) {
        error_log('Error fetching course: ' . $e->getMessage());
    }
}

// Redirect if course not found
if (!$course) {
    header('Location: courses.php');
    exit;
}

// Parse JSON fields if they exist
if (!empty($course['what_you_learn']) && is_string($course['what_you_learn'])) {
    $course['what_you_learn'] = json_decode($course['what_you_learn'], true) ?: [];
} else {
    $course['what_you_learn'] = [];
}

if (!empty($course['requirements']) && is_string($course['requirements'])) {
    $course['requirements'] = json_decode($course['requirements'], true) ?: [];
} else {
    $course['requirements'] = [];
}

// Format last updated date
$lastUpdated = 'غير محدد';
if (!empty($course['updated_at'])) {
    $date = new DateTime($course['updated_at']);
    $months = [
        1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
        5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
        9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'
    ];
    $lastUpdated = $months[(int)$date->format('n')] . ' ' . $date->format('Y');
}

// Old hardcoded data (backup)
$coursesData = [
  "digital-marketing" => [
    "title" => "التسويق الرقمي",
    "subtitle" => "استراتيجيات النمو عبر المنصات الرقمية",
    "description" => "برنامج مكثف يساعدك على بناء منظومة تسويق رقمي مربحة خطوة بخطوة مع قوالب جاهزة للتطبيق السريع على مشروعك.",
    "image" => "images/uwQ7GXLmkH.jpg",
    "instructor" => "أ. محمد أحمد",
    "instructor_bio" => "خبير تسويق رقمي بخبرة 10+ سنوات في السوق المصري والخليجي",
    "duration" => "8 ساعات",
    "lessons_count" => "12 درس",
    "students" => "2,450",
    "rating" => "4.7",
    "reviews_count" => "523",
    "level" => "مبتدئ",
    "language" => "العربية",
    "price" => "799 ج.م",
    "last_updated" => "فبراير 2025",
    "what_you_learn" => [
      "بناء هوية رقمية متكاملة واختيار المنصات الأنسب لنشاطك",
      "استراتيجية المحتوى وتسلسل الحملات المدفوعة (فيسبوك / إنستجرام)",
      "تحليل الأداء باستخدام Meta Ads Manager وGoogle Analytics",
      "خطط إعادة الاستهداف ورفع معدل التحويل",
      "قوالب خطة تسويق شهري جاهزة للتعديل",
      "تتبع النتائج والميزانية بشكل احترافي"
    ],
    "requirements" => [
      "لا توجد متطلبات مسبقة",
      "حساب على فيسبوك وإنستجرام",
      "حاسوب أو موبايل متصل بالإنترنت"
    ],
    "course_content" => [
      [
        "section" => "المقدمة والأساسيات",
        "lessons" => ["مقدمة إلى التسويق الرقمي", "فهم سلوك العملاء", "اختيار المنصات المناسبة"]
      ],
      [
        "section" => "إعلانات فيسبوك وإنستجرام",
        "lessons" => ["إنشاء حملة إعلانية", "استهداف الجمهور", "تحسين الأداء"]
      ],
      [
        "section" => "التحليل والقياس",
        "lessons" => ["مؤشرات الأداء الرئيسية", "Google Analytics", "تقارير الأداء"]
      ]
    ],
    "instructor_courses" => 5,
    "welcome_video" => "video.mp4"
  ],
  "german-kickstart" => [
    "title" => "German Kickstart – Mini Course",
    "subtitle" => "تعلم الألمانية من الصفر في 90 دقيقة",
    "description" => "Mini Course عملي يمنحك أساس اللغة الألمانية خلال 90 دقيقة مع خطة متابعة لمدة 30 يومًا لضمان التزامك واستمرارك.",
    "image" => "images/german-kickstart.jpg",
    "instructor" => "فريق إشترى للغات",
    "instructor_bio" => "فريق متخصص في تعليم اللغات الأجنبية بطرق عملية وسريعة",
    "duration" => "90 دقيقة",
    "lessons_count" => "7 وحدات",
    "students" => "1,850",
    "rating" => "4.8",
    "reviews_count" => "342",
    "level" => "مبتدئ",
    "language" => "العربية",
    "price" => "5 SAR",
    "last_updated" => "يناير 2025",
    "what_you_learn" => [
      "50 كلمة ألمانية أساسية مع النطق الصحيح",
      "10 قواعد ضرورية للمستوى A1",
      "25 جملة محادثة للحياة اليومية",
      "خطة دراسة 30 يوم للوصول إلى A1",
      "أفضل 20 وظيفة بالألماني + الرواتب",
      "نصائح مقابلات ألمانية جاهزة"
    ],
    "requirements" => [
      "لا توجد خبرة سابقة مطلوبة",
      "الرغبة في التعلم والممارسة اليومية",
      "30 دقيقة يومياً للمذاكرة"
    ],
    "course_content" => [
      [
        "section" => "البداية الصحيحة",
        "lessons" => ["Kickstart Mindset", "فرص الألماني في السوق", "خطة التعلم"]
      ],
      [
        "section" => "الكلمات والقواعد",
        "lessons" => ["50 كلمة أساسية", "10 قواعد ضرورية", "تمارين النطق"]
      ],
      [
        "section" => "المحادثة والتطبيق",
        "lessons" => ["25 جملة يومية", "مواقف حياتية", "خطة 30 يوم"]
      ]
    ],
    "instructor_courses" => 3,
    "welcome_video" => "https://cdn.coverr.co/videos/coverr-language-learning-4321/1080p.mp4"
  ]
];

// Course already fetched from database above
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo htmlspecialchars($course['title']); ?> - أكاديمية إشترى</title>
  <link rel="stylesheet" href="css/bootstrap.css" />
  <link rel="stylesheet" href="css/font-awesome.min.css" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/media.css" />
  <link rel="stylesheet" href="css/bootstrap-rtl.css" />
  <link href="https://fonts.googleapis.com/css?family=Cairo&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/academy.css" />
  <style>
    .course-details-header {
      background: linear-gradient(135deg, #1a1a2e 0%, #0f0f1e 100%);
      padding: 100px 0 40px;
      color: white;
    }

    .course-details-header h1 {
      font-size: 36px;
      font-weight: bold;
      margin-bottom: 15px;
      font-family: 'Cairo', sans-serif;
    }

    .course-details-header .subtitle {
      font-size: 20px;
      margin-bottom: 20px;
      color: rgba(255, 255, 255, 0.9);
    }

    .rating-section {
      display: flex;
      align-items: center;
      gap: 20px;
      margin: 25px 0;
      flex-wrap: wrap;
    }

    .rating-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-weight: bold;
      font-size: 18px;
      color: #f4c150;
    }

    .rating-badge .fa-star {
      color: #f4c150;
    }

    .rating-text {
      color: rgba(255, 255, 255, 0.7);
      font-size: 14px;
      font-weight: normal;
    }

    .students-count {
      font-size: 15px;
      font-weight: 500;
    }

    .meta-info {
      display: flex;
      gap: 25px;
      flex-wrap: wrap;
      font-size: 15px;
      color: rgba(255, 255, 255, 0.85);
      margin-top: 20px;
      padding-top: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.15);
    }

    .meta-info span {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .meta-info i {
      opacity: 0.8;
    }

    .breadcrumb-details {
      background: transparent;
      padding: 0;
      margin-bottom: 20px;
    }

    .breadcrumb-details > li + li:before {
      content: "‹";
      color: rgba(255, 255, 255, 0.6);
      padding: 0 8px;
    }

    .breadcrumb-details a {
      color: rgba(255, 255, 255, 0.8);
    }

    .breadcrumb-details a:hover {
      color: white;
      text-decoration: none;
    }

    .breadcrumb-details .active {
      color: rgba(255, 255, 255, 0.6);
    }

    .details-content {
      padding: 40px 0;
      background: #f5f4ec;
    }

    .content-card {
      background: white;
      border-radius: 12px;
      padding: 30px;
      margin-bottom: 30px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .content-card h2 {
      font-size: 28px;
      font-weight: bold;
      color: #2d4d53;
      margin-bottom: 20px;
      font-family: 'Cairo', sans-serif;
    }

    .content-card h3 {
      font-size: 22px;
      font-weight: bold;
      color: #2d4d53;
      margin-bottom: 15px;
      font-family: 'Cairo', sans-serif;
    }

    .learn-list, .requirements-list {
      list-style: none;
      padding: 0;
    }

    .learn-list li, .requirements-list li {
      padding: 12px 0;
      padding-right: 30px;
      position: relative;
      font-size: 16px;
      line-height: 1.6;
      color: #4a4a4a;
      border-bottom: 1px solid #f0f0f0;
    }

    .learn-list li:last-child, .requirements-list li:last-child {
      border-bottom: none;
    }

    .learn-list li:before {
      content: "\f00c";
      font-family: FontAwesome;
      position: absolute;
      right: 0;
      color: #235560;
      font-weight: bold;
    }

    .requirements-list li:before {
      content: "\f111";
      font-family: FontAwesome;
      position: absolute;
      right: 0;
      font-size: 8px;
      color: #666;
      top: 18px;
    }

    .course-curriculum {
      margin-top: 20px;
    }

    .curriculum-section {
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      margin-bottom: 15px;
      overflow: hidden;
    }

    .curriculum-header {
      background: #f8f8f8;
      padding: 18px 20px;
      font-weight: bold;
      font-size: 16px;
      color: #2d4d53;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: all 0.3s ease;
    }

    .curriculum-header:hover {
      background: #efefef;
    }

    .curriculum-body {
      padding: 15px 20px;
      background: white;
    }

    .curriculum-body ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .curriculum-body li {
      padding: 10px 0;
      padding-right: 25px;
      position: relative;
      color: #666;
    }

    .curriculum-body li:before {
      content: "\f04b";
      font-family: FontAwesome;
      position: absolute;
      right: 0;
      font-size: 12px;
      color: #235560;
    }

    .sidebar-card {
      position: sticky;
      top: 80px;
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    }

    .sidebar-preview {
      position: relative;
      height: 200px;
      background: #000;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      overflow: hidden;
    }

    .sidebar-preview img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .preview-play {
      position: absolute;
      width: 70px;
      height: 70px;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 28px;
      color: #235560;
      transition: all 0.3s ease;
    }

    .sidebar-preview:hover .preview-play {
      transform: scale(1.1);
      background: white;
    }

    .sidebar-body {
      padding: 25px;
    }

    .price-tag {
      font-size: 42px;
      font-weight: bold;
      color: #2d4d53;
      margin-bottom: 8px;
      font-family: 'Cairo', sans-serif;
    }

    .original-price {
      font-size: 20px;
      color: #999;
      text-decoration: line-through;
      font-weight: normal;
      margin-right: 10px;
    }

    .discount-badge {
      display: inline-block;
      background: #235560;
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      font-size: 14px;
      font-weight: bold;
      margin-bottom: 15px;
    }

    .btn-enroll {
      width: 100%;
      padding: 18px;
      font-size: 18px;
      font-weight: bold;
      background: linear-gradient(135deg, #235560 0%, #2d6e7c 100%);
      color: white;
      border: none;
      border-radius: 8px;
      transition: all 0.3s ease;
      margin-bottom: 12px;
      box-shadow: 0 4px 15px rgba(35, 85, 96, 0.25);
    }

    .btn-enroll:hover {
      background: linear-gradient(135deg, #1f4148 0%, #235560 100%);
      transform: translateY(-3px);
      box-shadow: 0 6px 25px rgba(35, 85, 96, 0.4);
      color: white;
    }

    .btn-enroll i {
      margin-right: 8px;
    }

    .sidebar-includes {
      margin-top: 25px;
      padding-top: 25px;
      border-top: 1px solid #e0e0e0;
    }

    .sidebar-includes h4 {
      font-size: 18px;
      font-weight: bold;
      margin-bottom: 15px;
      color: #2d4d53;
    }

    .sidebar-includes ul {
      list-style: none;
      padding: 0;
    }

    .sidebar-includes li {
      padding: 10px 0;
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 14px;
      color: #666;
    }

    .sidebar-includes li i {
      color: #235560;
      font-size: 16px;
    }

    .instructor-card {
      display: flex;
      gap: 20px;
      align-items: start;
    }

    .instructor-avatar {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: linear-gradient(135deg, #235560 0%, #2d6e7c 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 32px;
      font-weight: bold;
      flex-shrink: 0;
    }

    .instructor-info h3 {
      margin-top: 0;
      margin-bottom: 8px;
    }

    .instructor-stats {
      display: flex;
      gap: 20px;
      margin: 15px 0;
      font-size: 14px;
      color: #666;
    }

    .instructor-stats span {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    @media (max-width: 991px) {
      .sidebar-card {
        position: static;
        margin-bottom: 30px;
      }
    }
  </style>
</head>
<body>
  <?php require_once 'includes/navbar.php'; ?>

  <header class="course-details-header">
    <div class="container">
      <ol class="breadcrumb breadcrumb-details">
        <li><a href="index.php">الرئيسية</a></li>
        <li><a href="courses.php">الدورات</a></li>
        <li class="active"><?php echo htmlspecialchars($course['title']); ?></li>
      </ol>
      
      <h1><?php echo htmlspecialchars($course['title']); ?></h1>
      <p class="subtitle"><?php echo htmlspecialchars($course['subtitle']); ?></p>
      <p style="font-size: 18px; line-height: 1.7; margin-bottom: 20px;">
        <?php echo htmlspecialchars($course['description']); ?>
      </p>

      <div class="rating-section">
        <span class="rating-badge">
          <?php echo $course['rating']; ?>
          <i class="fa fa-star"></i>
        </span>
        <span class="rating-text">(<?php echo $course['reviews_count']; ?> تقييم)</span>
        <span class="students-count"><?php echo number_format($course['students_count']); ?> طالب</span>
      </div>

      <div class="meta-info">
        <span><i class="fa fa-user-circle"></i> بواسطة <?php echo htmlspecialchars($course['instructor']); ?></span>
        <span><i class="fa fa-refresh"></i> آخر تحديث <?php echo $lastUpdated; ?></span>
        <span><i class="fa fa-globe"></i> <?php echo $course['language']; ?></span>
        <span><i class="fa fa-signal"></i> <?php echo $course['level']; ?></span>
      </div>
    </div>
  </header>

  <section class="details-content">
    <div class="container">
      <div class="row">
        <div class="col-md-8">
          <!-- What You'll Learn -->
          <div class="content-card">
            <h2>ماذا ستتعلم</h2>
            <?php if (!empty($course['what_you_learn'])): ?>
              <ul class="learn-list">
                <?php foreach ($course['what_you_learn'] as $item): ?>
                  <li><?php echo htmlspecialchars($item); ?></li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <p style="color: #999; text-align: center; padding: 20px;">
                لم يتم إضافة محتوى "ماذا ستتعلم" بعد. يرجى تحديث الدورة من لوحة التحكم.
              </p>
            <?php endif; ?>
          </div>

          <!-- Course Content -->
          <div class="content-card">
            <h2>محتوى الدورة</h2>
            <p style="margin-bottom: 20px; color: #666;">
              <?php echo $course['lessons_count']; ?> • <?php echo $course['duration']; ?> من المحتوى
            </p>
            <div class="course-curriculum">
              <?php if (!empty($courseSections)): ?>
                <?php foreach ($courseSections as $section): ?>
                  <div class="curriculum-section">
                    <div class="curriculum-header">
                      <span><?php echo htmlspecialchars($section['section']); ?></span>
                      <span><?php echo count($section['lessons']); ?> دروس</span>
                    </div>
                    <div class="curriculum-body">
                      <ul>
                        <?php foreach ($section['lessons'] as $lesson): ?>
                          <li><?php echo htmlspecialchars($lesson); ?></li>
                        <?php endforeach; ?>
                      </ul>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <p style="color: #999; text-align: center; padding: 20px;">
                  محتوى الدورة متاح بعد التسجيل
                </p>
              <?php endif; ?>
            </div>
          </div>

          <!-- Requirements -->
          <div class="content-card">
            <h2>المتطلبات</h2>
            <?php if (!empty($course['requirements'])): ?>
              <ul class="requirements-list">
                <?php foreach ($course['requirements'] as $req): ?>
                  <li><?php echo htmlspecialchars($req); ?></li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <p style="color: #999; text-align: center; padding: 20px;">
                لم يتم إضافة المتطلبات بعد. يرجى تحديث الدورة من لوحة التحكم.
              </p>
            <?php endif; ?>
          </div>

          <!-- Instructor -->
          <div class="content-card">
            <h2>المدرب</h2>
            <div class="instructor-card">
              <div class="instructor-avatar">
                <?php echo mb_substr($course['instructor'], 0, 1); ?>
              </div>
              <div class="instructor-info">
                <h3><?php echo htmlspecialchars($course['instructor']); ?></h3>
                <p style="color: #666; margin-bottom: 10px;">
                  <?php echo htmlspecialchars($course['instructor_bio']); ?>
                </p>
                <div class="instructor-stats">
                  <span><i class="fa fa-star"></i> <?php echo $course['rating']; ?> تقييم المدرب</span>
                  <span><i class="fa fa-users"></i> <?php echo number_format($course['students_count']); ?> طالب</span>
                  <span><i class="fa fa-play-circle"></i> <?php echo $instructorCourseCount; ?> دورات</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="sidebar-card">
            <div class="sidebar-preview" onclick="window.location.href='course.php?id=<?php echo $courseId; ?>'">
              <img src="<?php echo htmlspecialchars($course['image']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>">
              <div class="preview-play">
                <i class="fa fa-play"></i>
              </div>
            </div>
            <div class="sidebar-body">
              <div class="price-tag"><?php echo number_format($course['price'], 2); ?> ج.م</div>
              <a href="checkout.php?course_id=<?php echo $course['course_id']; ?>" class="btn btn-enroll">
                <i class="fa fa-play-circle"></i> ابدأ الدورة الآن
              </a>
              <a href="courses.php" class="btn btn-default" style="width: 100%; text-align: center; padding: 14px;">
                <i class="fa fa-arrow-right"></i> العودة للدورات
              </a>

              <div class="sidebar-includes">
                <h4>تشمل الدورة:</h4>
                <ul>
                  <li><i class="fa fa-video-camera"></i> <?php echo $course['duration']; ?> فيديو حسب الطلب</li>
                  <li><i class="fa fa-file-text"></i> موارد قابلة للتحميل</li>
                  <li><i class="fa fa-mobile"></i> الوصول عبر الموبايل والتلفزيون</li>
                  <li><i class="fa fa-infinity"></i> وصول كامل مدى الحياة</li>
                  <li><i class="fa fa-certificate"></i> شهادة إتمام</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer class="academy-footer">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <h5>عن أكاديمية إشترى</h5>
          <p>مساحتك للتعلم والتطوير في عالم الأعمال. تم تصميم الدورات لمساعدتك على تحويل فكرتك إلى مشروع ناجح.</p>
        </div>
        <div class="col-md-6">
          <h5>تواصل معنا</h5>
          <ul class="list-unstyled">
            <li><i class="fa fa-envelope"></i> academy@eshterybusiness.com</li>
            <li><i class="fa fa-phone"></i> 01063339726</li>
            <li><i class="fa fa-map-marker"></i> 12 Street 161, Maadi, Cairo</li>
          </ul>
        </div>
      </div>
    </div>
  </footer>

  <a href="https://api.whatsapp.com/send?phone=+201063339726&text=Welcome to Eshtery Business Academy." class="float1" target="_blank">
    <i class="fa fa-whatsapp my-float1"></i>
  </a>
  <a href="tel:+201063339726" class="float2" target="_blank">
    <i class="fa fa-phone my-float2"></i>
  </a>

  <script src="js/jquery-2.1.1.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
</body>
</html>

