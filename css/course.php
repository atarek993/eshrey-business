<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Get course ID from URL
$courseId = isset($_GET['id']) ? $_GET['id'] : '';

// Fetch course from database
$course = null;
$lessons = [];

if ($courseId) {
    try {
        // Get course details
        $stmt = $pdo->prepare("
            SELECT * FROM courses 
            WHERE course_id = ? AND status = 'active'
        ");
        $stmt->execute([$courseId]);
        $course = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Get course content/lessons
        if ($course) {
            $stmt = $pdo->prepare("
                SELECT * FROM course_content 
                WHERE course_id = ?
                ORDER BY lesson_order ASC, id ASC
            ");
            $stmt->execute([$course['id']]);
            $allLessons = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Separate welcome video from regular lessons
            $welcomeVideo = null;
            $lessons = [];
            
            foreach ($allLessons as $lesson) {
                if ($lesson['is_welcome_video'] == 1) {
                    $welcomeVideo = $lesson;
                } else {
                    $lessons[] = $lesson;
                }
            }
            
            // If no lessons at all, keep empty array
            if (empty($allLessons)) {
                $lessons = [];
            }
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

// Old hardcoded data (backup)
$coursesData = [
  "digital-marketing" => [
    "title" => "التسويق الرقمي",
    "description" => "تعلم استراتيجيات التسويق الرقمي الحديثة من خلال إعلانات فيسبوك وإنستجرام، تحليل البيانات، وقياس الأداء لتحقيق أهدافك التسويقية.",
    "image" => "images/uwQ7GXLmkH.jpg",
    "instructor" => "أ. محمد أحمد",
    "duration" => "8 ساعات",
    "lessons_count" => "12 درس",
    "welcome_video" => [
      "title" => "مرحباً بك في دورة التسويق الرقمي",
      "duration" => "04:15",
      "src" => "video.mp4",
      "description" => "مرحباً بك! في هذا الفيديو التعريفي، سنعطيك نظرة شاملة على محتوى الدورة وكيف ستساعدك على بناء استراتيجية تسويق رقمي ناجحة."
    ],
    "videos" => [
      [
        "title" => "مقدمة إلى التسويق الرقمي",
        "duration" => "12:45",
        "src" => "video.mp4",
        "description" => "نظرة عامة على التسويق الرقمي وأهميته في العصر الحديث"
      ],
      [
        "title" => "إعلانات فيسبوك وإنستجرام",
        "duration" => "09:30",
        "src" => "https://cdn.coverr.co/videos/coverr-team-meeting-8472/1080p.mp4",
        "description" => "كيفية إنشاء وإدارة حملات إعلانية فعالة على منصات التواصل"
      ],
      [
        "title" => "تحليلات الأداء وقياس النتائج",
        "duration" => "15:10",
        "src" => "https://cdn.coverr.co/videos/coverr-working-late-6874/1080p.mp4",
        "description" => "استخدام أدوات التحليل لقياس نجاح حملاتك التسويقية"
      ],
    ],
  ],
  "operations" => [
    "title" => "تشغيل وإدارة المشاريع",
    "description" => "دليل شامل لإدارة العمليات اليومية، بناء الفرق، تطوير أنظمة العمل، وتوسيع نطاق مشروعك بطريقة فعالة ومستدامة.",
    "image" => "images/1qIHnmeZcBO.jpg",
    "instructor" => "د. سارة علي",
    "duration" => "10 ساعات",
    "lessons_count" => "15 درس",
    "welcome_video" => [
      "title" => "مقدمة الدورة - تشغيل وإدارة المشاريع",
      "duration" => "06:00",
      "src" => "https://cdn.coverr.co/videos/coverr-business-meeting-9070/1080p.mp4",
      "description" => "أهلاً وسهلاً! تعرف على محاور الدورة وكيف ستساعدك على بناء نظام تشغيل احترافي لمشروعك."
    ],
    "videos" => [
      [
        "title" => "بناء دليل العمليات",
        "duration" => "11:05",
        "src" => "https://cdn.coverr.co/videos/coverr-business-meeting-9070/1080p.mp4",
        "description" => "كيفية توثيق العمليات وإنشاء دليل شامل للعمل"
      ],
      [
        "title" => "إدارة فرق العمل",
        "duration" => "13:58",
        "src" => "https://cdn.coverr.co/videos/coverr-coaching-session-1080p/Tk4GvAYNMj",
        "description" => "استراتيجيات بناء وقيادة فرق عمل عالية الأداء"
      ],
      [
        "title" => "تحسين سلاسل التوريد",
        "duration" => "10:22",
        "src" => "https://cdn.coverr.co/videos/coverr-market-analysis-1080p/5hUpfUrV2a",
        "description" => "تطوير وتحسين عمليات التوريد والإمداد"
      ],
    ],
  ],
  "finance" => [
    "title" => "التمويل والاستثمار",
    "description" => "افهم القوائم المالية، تحليل الفرص الاستثمارية، إدارة التدفقات النقدية، واتخاذ قرارات مالية ذكية لمشروعك.",
    "image" => "images/WhatsApp Image 2025-02-13 at 3.34.51 PM.jpeg",
    "instructor" => "أ. خالد حسن",
    "duration" => "6 ساعات",
    "lessons_count" => "10 دروس",
    "welcome_video" => [
      "title" => "فيديو ترحيبي - التمويل والاستثمار",
      "duration" => "05:00",
      "src" => "https://cdn.coverr.co/videos/coverr-stock-exchange-5568/1080p.mp4",
      "description" => "مرحباً! سنبدأ معك رحلة فهم الأرقام واتخاذ قرارات مالية ذكية لمشروعك. تعرف على ما ينتظرك في هذه الدورة."
    ],
    "videos" => [
      [
        "title" => "تحليل القوائم المالية",
        "duration" => "08:40",
        "src" => "https://cdn.coverr.co/videos/coverr-stock-exchange-5568/1080p.mp4",
        "description" => "فهم وتحليل القوائم المالية الأساسية للمشاريع"
      ],
      [
        "title" => "تقييم الفرص الاستثمارية",
        "duration" => "14:12",
        "src" => "https://cdn.coverr.co/videos/coverr-business-analytics-2181/1080p.mp4",
        "description" => "كيفية تقييم المشاريع والفرص الاستثمارية المختلفة"
      ],
      [
        "title" => "إدارة التدفقات النقدية",
        "duration" => "09:55",
        "src" => "https://cdn.coverr.co/videos/coverr-coffee-and-cash-flow-1080p/9apIGyNTLK",
        "description" => "إدارة السيولة والتدفقات النقدية بشكل فعال"
      ],
    ],
  ],
  "german-kickstart" => [
    "title" => "German Kickstart – Mini Course",
    "description" => "انطلاقة قوية لتعلم الألمانية في 90 دقيقة مع كلمات أساسية، قواعد ضرورية، جمل محادثة وخطة دراسة شهر كامل.",
    "image" => "images/german-kickstart.jpg",
    "instructor" => "فريق إشترى للغات",
    "duration" => "90 دقيقة",
    "lessons_count" => "7 وحدات",
    "welcome_video" => [
      "title" => "فيديو ترحيبي - نظرة عامة على الدورة",
      "duration" => "05:30",
      "src" => "https://cdn.coverr.co/videos/coverr-language-learning-4321/1080p.mp4",
      "description" => "مرحباً بك في دورة German Kickstart! في هذا الفيديو، سنعطيك نظرة شاملة على ما ستتعلمه وكيف ستحقق أقصى استفادة من هذه الدورة."
    ],
    "videos" => [
      [
        "title" => "Kickstart Mindset & Motivation",
        "duration" => "06:30",
        "src" => "https://cdn.coverr.co/videos/coverr-language-learning-4321/1080p.mp4",
        "description" => "تعرف على فرص الألماني وكيف تغيّر مسارك المهني مع خطة الانطلاق الصحيحة."
      ],
      [
        "title" => "Top 50 German Words",
        "duration" => "12:05",
        "src" => "https://cdn.coverr.co/videos/coverr-dictionary-focus-6803/1080p.mp4",
        "description" => "أهم الكلمات اليومية مع النطق الصحيح وتمارين سريعة لتثبيت المفردات."
      ],
      [
        "title" => "Essential Grammar & Daily Phrases",
        "duration" => "14:40",
        "src" => "https://cdn.coverr.co/videos/coverr-language-classroom-5384/1080p.mp4",
        "description" => "الضمائر، تركيب الجملة، جمل المحادثة الأساسية وخطة المذاكرة لمدة 30 يوم."
      ],
    ],
  ],
];

// Course and lessons already fetched from database above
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
  <link rel="stylesheet" href="css/jquery.fancybox.min.css" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/media.css" />
  <link rel="stylesheet" href="css/animate.css" />
  <link rel="stylesheet" href="css/bootstrap-rtl.css" />
  <link href="https://fonts.googleapis.com/css?family=Cairo&display=swap" rel="stylesheet">
  <link href="css/owl.carousel.min.css" rel="stylesheet">
  <link href="css/owl.theme.default.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/academy.css" />
  <style>
    .course-header {
      background: linear-gradient(135deg, rgba(35, 85, 96, 0.95) 0%, rgba(45, 77, 83, 0.95) 100%), 
                  url('<?php echo htmlspecialchars($course['image']); ?>') center/cover;
      padding: 120px 0 80px;
      position: relative;
      color: white;
      margin-top: 60px;
    }

    .course-header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.3);
    }

    .course-header .container {
      position: relative;
      z-index: 2;
    }

    .course-header h1 {
      font-size: 48px;
      font-weight: bold;
      margin-bottom: 20px;
      text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
    }

    .course-header-meta {
      display: flex;
      gap: 30px;
      margin-top: 20px;
      flex-wrap: wrap;
    }

    .header-meta-item {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 16px;
    }

    .header-meta-item i {
      font-size: 20px;
    }

    .breadcrumb-custom {
      background: transparent;
      padding: 0;
      margin-bottom: 20px;
    }

    .breadcrumb-custom > li + li:before {
      content: "‹ ";
      color: white;
      padding: 0 8px;
    }

    .breadcrumb-custom > li > a {
      color: rgba(255, 255, 255, 0.8);
      transition: all 0.3s ease;
    }

    .breadcrumb-custom > li > a:hover {
      color: white;
      text-decoration: none;
    }

    .breadcrumb-custom > .active {
      color: white;
    }

    .video-section {
      padding: 60px 0;
      background: #f5f4ec;
    }

    .current-lesson-title {
      font-size: 28px;
      font-weight: bold;
      color: #2d4d53;
      margin-bottom: 15px;
      font-family: 'Cairo', sans-serif;
    }

    .current-lesson-description {
      color: #666;
      font-size: 16px;
      line-height: 1.8;
      margin-bottom: 25px;
      font-family: 'Cairo', sans-serif;
    }

    .about-course {
      background: white;
      padding: 50px 0;
    }

    .about-course h2 {
      font-size: 36px;
      font-weight: bold;
      color: #2d4d53;
      margin-bottom: 25px;
      font-family: 'Cairo', sans-serif;
    }

    .about-course p {
      font-size: 18px;
      line-height: 1.8;
      color: #666;
      font-family: 'Cairo', sans-serif;
    }
  </style>
</head>

<body>
  <?php require_once 'includes/navbar.php'; ?>

  <header class="course-header">
    <div class="container">
      <ol class="breadcrumb breadcrumb-custom">
        <li><a href="index.php">الرئيسية</a></li>
        <li><a href="courses.php">الدورات</a></li>
        <li class="active"><?php echo htmlspecialchars($course['title']); ?></li>
      </ol>
      <h1><?php echo htmlspecialchars($course['title']); ?></h1>
      <p style="font-size: 18px; line-height: 1.8; margin-bottom: 20px;">
        <?php echo htmlspecialchars($course['description']); ?>
      </p>
      <div class="course-header-meta">
        <div class="header-meta-item">
          <i class="fa fa-user"></i>
          <span><?php echo htmlspecialchars($course['instructor']); ?></span>
        </div>
        <div class="header-meta-item">
          <i class="fa fa-clock-o"></i>
          <span><?php echo htmlspecialchars($course['duration']); ?></span>
        </div>
        <div class="header-meta-item">
          <i class="fa fa-play-circle"></i>
          <span><?php echo htmlspecialchars($course['lessons_count']); ?></span>
        </div>
      </div>
    </div>
  </header>

  <section class="video-section">
    <div class="container">
      <div class="row">
        <div class="col-md-8">
          <div class="video-wrapper">
            <video id="course-player" class="academy-player active-player" controls preload="metadata" poster="<?php echo htmlspecialchars($course['image']); ?>">
              <?php
              $firstVideoSrc = '';
              if (isset($welcomeVideo)) {
                  $firstVideoSrc = $welcomeVideo['video_url'];
              } elseif (!empty($lessons)) {
                  $firstVideoSrc = $lessons[0]['video_url'];
              }
              ?>
              <source src="<?php echo htmlspecialchars($firstVideoSrc); ?>" type="video/mp4">
              المتصفح الخاص بك لا يدعم تشغيل الفيديو.
            </video>
          </div>
          <div style="background: white; padding: 30px; margin-top: 20px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);">
            <h2 class="current-lesson-title" id="current-lesson-title">
              <?php
              if (isset($welcomeVideo)) {
                  echo htmlspecialchars($welcomeVideo['lesson_title']);
              } elseif (!empty($lessons)) {
                  echo htmlspecialchars($lessons[0]['lesson_title']);
              }
              ?>
            </h2>
            <p class="current-lesson-description" id="current-lesson-description">
              <?php
              if (isset($welcomeVideo)) {
                  echo htmlspecialchars($welcomeVideo['lesson_description'] ?? '');
              } elseif (!empty($lessons)) {
                  echo htmlspecialchars($lessons[0]['lesson_description'] ?? '');
              }
              ?>
            </p>
          </div>
        </div>
        
        <div class="col-md-4">
          <div class="panel panel-default playlist">
            <div class="panel-heading">
              <h3 class="panel-title">قائمة الدروس</h3>
            </div>
             <ul class="list-group" id="playlist">
              <?php if (isset($welcomeVideo)): ?>
                <li class="list-group-item playlist-item active" style="background: #f0f8f9; border-left: 4px solid #235560;"
                    data-video-src="<?php echo htmlspecialchars($welcomeVideo['video_url']); ?>"
                    data-video-title="<?php echo htmlspecialchars($welcomeVideo['lesson_title']); ?>"
                    data-video-description="<?php echo htmlspecialchars($welcomeVideo['lesson_description'] ?? ''); ?>"
                    data-lesson-number="0">
                  <div class="playlist-item-content">
                    <span class="lesson-title">
                      <strong><i class="fa fa-star" style="color: #f4c150;"></i></strong> <?php echo htmlspecialchars($welcomeVideo['lesson_title']); ?>
                    </span>
                    <span class="lesson-duration">
                      <i class="fa fa-clock-o"></i> <?php echo htmlspecialchars($welcomeVideo['video_duration']); ?>
                    </span>
                  </div>
                </li>
              <?php endif; ?>
              <?php if (!empty($lessons)): ?>
                <?php foreach ($lessons as $index => $lesson): ?>
                  <li class="list-group-item playlist-item"
                      data-video-src="<?php echo htmlspecialchars($lesson['video_url']); ?>"
                      data-video-title="<?php echo htmlspecialchars($lesson['lesson_title']); ?>"
                      data-video-description="<?php echo htmlspecialchars($lesson['lesson_description'] ?? ''); ?>"
                      data-lesson-number="<?php echo $index + 1; ?>">
                    <div class="playlist-item-content">
                      <span class="lesson-title">
                        <strong><?php echo $index + 1; ?>.</strong> <?php echo htmlspecialchars($lesson['lesson_title']); ?>
                        <?php if ($lesson['is_preview'] == 1): ?>
                          <span style="background: #4CAF50; color: white; font-size: 10px; padding: 2px 6px; border-radius: 3px; margin-right: 5px;">معاينة</span>
                        <?php endif; ?>
                      </span>
                      <span class="lesson-duration">
                        <i class="fa fa-clock-o"></i> <?php echo htmlspecialchars($lesson['video_duration'] ?? 'N/A'); ?>
                      </span>
                    </div>
                  </li>
                <?php endforeach; ?>
              <?php else: ?>
                <li class="list-group-item" style="text-align: center; color: #999;">
                  لا يوجد محتوى متاح لهذه الدورة حالياً
                </li>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="about-course">
    <div class="container">
      <h2>عن هذه الدورة</h2>
      <p><?php echo htmlspecialchars($course['description']); ?></p>
      <div style="margin-top: 30px;">
        <a href="courses.php" class="btn btn-default btn-lg">
          <i class="fa fa-arrow-right"></i> العودة إلى جميع الدورات
        </a>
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

  <!--whatapp-->
  <a href="https://api.whatsapp.com/send?phone=+201063339726&text=Welcome to Eshtery Business Academy." class="float1" target="_blank">
    <i class="fa fa-whatsapp my-float1"></i>
  </a>

  <a href="tel:+201063339726" class="float2" target="_blank">
    <i class="fa fa-phone my-float2"></i>
  </a>

  <script src="js/jquery-2.1.1.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script>
    (function ($) {
      var $player = $('#course-player');
      var $lessonTitle = $('#current-lesson-title');
      var $lessonDescription = $('#current-lesson-description');

      function loadVideo($item) {
        var src = $item.data('video-src');
        var title = $item.data('video-title');
        var description = $item.data('video-description');

        if (!src) return;

        // Update video source
        $player.find('source').attr('src', src);
        $player[0].load();
        $player[0].play();

        // Update lesson info
        $lessonTitle.text(title);
        $lessonDescription.text(description);

        // Update active state
        $('.playlist-item').removeClass('active');
        $item.addClass('active');

        // Scroll to top of video
        $('html, body').animate({
          scrollTop: $('.video-wrapper').offset().top - 100
        }, 500);
      }

      $('.playlist-item').on('click', function () {
        loadVideo($(this));
      });

      // Auto-play first video
      var $firstItem = $('.playlist-item').first();
      if ($firstItem.length) {
        loadVideo($firstItem);
      }
    })(jQuery);
  </script>
</body>
</html>

