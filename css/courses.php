<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Fetch active courses from database
try {
    $stmt = $pdo->query("
        SELECT 
            id,
            course_id,
            title,
            subtitle,
            description,
            image,
            instructor,
            duration,
            lessons_count,
            price,
            rating,
            reviews_count,
            students_count,
            level
        FROM courses 
        WHERE status = 'active'
        ORDER BY created_at DESC
    ");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $courses = [];
    error_log('Error fetching courses: ' . $e->getMessage());
}

// Old hardcoded data (backup)
$oldCourses = [
  [
    "id" => "digital-marketing",
    "title" => "التسويق الرقمي",
    "description" => "تعلم استراتيجيات التسويق الرقمي الحديثة من خلال إعلانات فيسبوك وإنستجرام، تحليل البيانات، وقياس الأداء لتحقيق أهدافك التسويقية.",
    "image" => "images/uwQ7GXLmkH.jpg",
    "instructor" => "أ. محمد أحمد",
    "duration" => "8 ساعات",
    "lessons" => "12 درس",
    "price" => "799 ج.م",
    "rating" => "4.7",
    "reviews" => "523",
    "details" => <<<HTML
      <div class="course-details">
        <div class="detail-intro">
          <p>برنامج مكثف يساعدك على بناء منظومة تسويق رقمي مربحة خطوة بخطوة مع قوالب جاهزة للتطبيق السريع على مشروعك.</p>
          <div class="detail-tags">
            <span><i class="fa fa-signal"></i> مناسب للمبتدئين</span>
            <span><i class="fa fa-rocket"></i> تطبيق عملي 100%</span>
            <span><i class="fa fa-line-chart"></i> تركيز على النتائج</span>
          </div>
        </div>

        <div class="detail-section">
          <h4 class="section-title">أهم المحاور</h4>
          <ul class="detail-list">
            <li>بناء هوية رقمية متكاملة واختيار المنصات الأنسب لنشاطك.</li>
            <li>استراتيجية المحتوى وتسلسل الحملات المدفوعة (فيسبوك / إنستجرام).</li>
            <li>تحليل الأداء باستخدام Meta Ads Manager وGoogle Analytics.</li>
            <li>خطط إعادة الاستهداف ورفع معدل التحويل.</li>
          </ul>
        </div>

        <div class="detail-section">
          <h4 class="section-title">ملفات وأدوات مرافقة</h4>
          <ul class="detail-list">
            <li>قوالب خطة تسويق شهري جاهزة للتعديل.</li>
            <li>Sheet لتتبع النتائج والميزانية.</li>
            <li>Checklist لإطلاق الحملات بدون أخطاء.</li>
          </ul>
        </div>

        <div class="detail-section">
          <h4 class="section-title">النتيجة النهائية</h4>
          <p>بنهاية الدورة يكون لديك نظام تسويق رقمي واضح بخطوات تنفيذية، مع القدرة على قراءة البيانات واتخاذ قرارات مدروسة.</p>
        </div>
      </div>
    HTML,
  ],
  [
    "id" => "operations",
    "title" => "تشغيل وإدارة المشاريع",
    "description" => "دليل شامل لإدارة العمليات اليومية، بناء الفرق، تطوير أنظمة العمل، وتوسيع نطاق مشروعك بطريقة فعالة ومستدامة.",
    "image" => "images/1qIHnmeZcBO.jpg",
    "instructor" => "د. سارة علي",
    "duration" => "10 ساعات",
    "lessons" => "15 درس",
    "price" => "899 ج.م",
    "rating" => "4.8",
    "reviews" => "412",
    "details" => <<<HTML
      <div class="course-details">
        <div class="detail-intro">
          <p>منهج تشغيلي عملي يضع لك إطار واضح لبناء فريق قوي، إدارة الجودة، ورفع كفاءة العمليات اليومية في شركتك.</p>
          <div class="detail-tags">
            <span><i class="fa fa-users"></i> إدارة فرق</span>
            <span><i class="fa fa-cogs"></i> أنظمة وتشغيل</span>
            <span><i class="fa fa-shield"></i> استدامة ونمو</span>
          </div>
        </div>

        <div class="detail-section">
          <h4 class="section-title">ما الذي سيتم تغطيته؟</h4>
          <ul class="detail-list">
            <li>تصميم هيكل تشغيل واضح وتحديد المسؤوليات (RACI).</li>
            <li>إدارة الجودة وقياس الأداء من خلال مؤشرات KPIs.</li>
            <li>بناء SOPs قابلة للتطبيق والتطوير.</li>
            <li>وضع خطط التوسع وموازنة الموارد.</li>
          </ul>
        </div>

        <div class="detail-section">
          <h4 class="section-title">مشروعات تطبيقية</h4>
          <ul class="detail-list">
            <li>إعداد دليل تشغيل مختصر لفريقك.</li>
            <li>تحليل فجوات العمليات الحالية ووضع خطة تحسين 30 يوم.</li>
            <li>Template لاجتماع أسبوعي فعال.</li>
          </ul>
        </div>

        <div class="detail-section">
          <h4 class="section-title">المخرجات المتوقعة</h4>
          <p>تخرج بخريطة تشغيل كاملة تمنحك رؤية على العمليات، تقلل الأخطاء، وتضاعف الإنتاجية.</p>
        </div>
      </div>
    HTML,
  ],
  [
    "id" => "finance",
    "title" => "التمويل والاستثمار",
    "description" => "افهم القوائم المالية، تحليل الفرص الاستثمارية، إدارة التدفقات النقدية، واتخاذ قرارات مالية ذكية لمشروعك.",
    "image" => "images/WhatsApp Image 2025-02-13 at 3.34.51 PM.jpeg",
    "instructor" => "أ. خالد حسن",
    "duration" => "6 ساعات",
    "lessons" => "10 دروس",
    "price" => "699 ج.م",
    "rating" => "4.6",
    "reviews" => "298",
    "details" => <<<HTML
      <div class="course-details">
        <div class="detail-intro">
          <p>رحلة عملية لفهم لغة الأرقام، قراءة القوائم المالية، وبناء خطة مالية تضمن استدامة شركتك ونموها.</p>
          <div class="detail-tags">
            <span><i class="fa fa-calculator"></i> إدارة مالية</span>
            <span><i class="fa fa-money"></i> تمويل واستثمار</span>
            <span><i class="fa fa-shield"></i> تقليل المخاطر</span>
          </div>
        </div>

        <div class="detail-section">
          <h4 class="section-title">موضوعات رئيسية</h4>
          <ul class="detail-list">
            <li>قراءة وتحليل القوائم المالية الثلاث (الدخل، الميزانية، التدفقات النقدية).</li>
            <li>تقييم الفرص الاستثمارية باستخدام NPV وIRR.</li>
            <li>بناء Budget وخطة Cash Flow واقعية.</li>
            <li>استراتيجيات تمويل من مستثمرين أو بنوك.</li>
          </ul>
        </div>

        <div class="detail-section">
          <h4 class="section-title">أدوات إضافية</h4>
          <ul class="detail-list">
            <li>قوالب Excel جاهزة للتحليل المالي.</li>
            <li>Checklists لتدقيق المصروفات وتقليل الهدر.</li>
            <li>دليل تفاوض مع المستثمرين.</li>
          </ul>
        </div>

        <div class="detail-section">
          <h4 class="section-title">أهداف الدورة</h4>
          <p>تحقيق وضوح مالي كامل، والاستعداد للتعامل مع المستثمرين والبنوك بثقة، مع خطة نمو مستدامة.</p>
        </div>
      </div>
    HTML,
  ],
  [
    "id" => "german-kickstart",
    "title" => "German Kickstart – Mini Course",
    "description" => "انطلاقة قوية لتعلم الألمانية في 90 دقيقة مع كلمات أساسية، قواعد ضرورية، جمل محادثة وخطة دراسة شهر كامل.",
    "image" => "images/german-kickstart.jpg",
    "instructor" => "فريق إشترى للغات",
    "duration" => "90 دقيقة",
    "lessons" => "7 وحدات",
    "price" => "5 SAR",
    "rating" => "4.9",
    "reviews" => "156",
    "details" => <<<HTML
      <div class="course-details">
        <div class="detail-intro">
          <p>Mini Course عملي يمنحك أساس اللغة الألمانية خلال 90 دقيقة مع خطة متابعة لمدة 30 يومًا لضمان التزامك واستمرارك.</p>
          <div class="detail-tags">
            <span><i class="fa fa-language"></i> مستوى A1</span>
            <span><i class="fa fa-clock-o"></i> 90 دقيقة مركزة</span>
            <span><i class="fa fa-headphones"></i> تدريب نطق</span>
          </div>
        </div>

        <div class="detail-section">
          <h4 class="section-title">الوحدات الرئيسية</h4>
          <div class="detail-grid">
            <div>
              <h5>Kickstart Mindset</h5>
              <p>مقدمة تحفيزية مع أرقام الرواتب والفرص المتاحة للألمانى في مصر والخليج.</p>
            </div>
            <div>
              <h5>50 كلمة أساسية</h5>
              <p>كلمات الاستخدام اليومي + ملف PDF للنطق وVoice Notes.</p>
            </div>
            <div>
              <h5>10 قواعد ضرورية</h5>
              <p>الضمائر، تصريف الأفعال، تركيب الجملة، النفي، السؤال، أدوات المعرفة والنكرة.</p>
            </div>
            <div>
              <h5>25 جملة محادثة</h5>
              <p>مواقف الحياة اليومية مع تمارين نطق وPDF للطباعة.</p>
            </div>
          </div>
        </div>

        <div class="detail-section">
          <h4 class="section-title">خطة الوصول لـ A1 خلال 30 يوم</h4>
          <ul class="detail-list">
            <li>الأسبوع 1: الحروف والكلمات الأساسية.</li>
            <li>الأسبوع 2: تكوين الجمل القصيرة.</li>
            <li>الأسبوع 3: القواعد الأساسية وتطبيقاتها.</li>
            <li>الأسبوع 4: المحادثة اليومية وتدريب النطق.</li>
          </ul>
        </div>

        <div class="detail-section">
          <h4 class="section-title">Bonus Pack</h4>
          <ul class="detail-list">
            <li>ملف أفضل 20 وظيفة بالألماني + رواتب مصر والخليج.</li>
            <li>نصائح مقابلات ألمانية جاهزة للاستخدام.</li>
            <li>مسار تحسين النطق + مصادر مجانية.</li>
          </ul>
        </div>

        <div class="detail-section">
          <h4 class="section-title">وسائل التسليم</h4>
          <ul class="detail-list">
            <li>فيديو رئيسي (أو ثلاث فيديوهات قصيرة).</li>
            <li>PDF شامل للوحدات + خطة 30 يوم.</li>
            <li>Voice Notes للنطق والتمارين.</li>
            <li>عرض خاص للكورس الكامل بخصم 50% لمدة 48 ساعة.</li>
          </ul>
        </div>
      </div>
    HTML,
  ],
];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>دورات أكاديمية إشترى - Eshtery Academy Courses</title>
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
    .course-card {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      margin-bottom: 40px;
      height: 100%;
      display: flex;
      flex-direction: column;
      border: 1px solid #f0f0f0;
    }

    .course-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
      border-color: #e0e0e0;
    }

    .course-image {
      width: 100%;
      height: 200px;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .course-card:hover .course-image {
      transform: scale(1.08);
    }

    .course-image-wrapper {
      overflow: hidden;
      position: relative;
      height: 200px;
      background: #f5f5f5;
    }

    .course-badge {
      position: absolute;
      top: 12px;
      right: 12px;
      background: rgba(35, 85, 96, 0.95);
      backdrop-filter: blur(10px);
      color: white;
      padding: 6px 14px;
      border-radius: 6px;
      font-size: 12px;
      font-weight: bold;
      z-index: 2;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .course-body {
      padding: 22px;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
    }

    .course-title {
      font-size: 20px;
      font-weight: bold;
      color: #2d4d53;
      margin-bottom: 12px;
      font-family: 'Cairo', sans-serif;
      line-height: 1.4;
      min-height: 56px;
    }

    .course-instructor {
      color: #666;
      font-size: 13px;
      margin-bottom: 12px;
      font-family: 'Cairo', sans-serif;
      font-weight: 500;
    }

    .course-instructor i {
      color: #235560;
      margin-left: 5px;
    }

    .course-rating {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 12px;
      font-size: 14px;
    }

    .course-rating .rating-number {
      font-weight: bold;
      color: #2d4d53;
    }

    .course-rating .fa-star {
      color: #f4c150;
      font-size: 13px;
    }

    .course-rating .rating-count {
      color: #999;
      font-size: 13px;
    }

    .course-description {
      color: #666;
      font-size: 14px;
      line-height: 1.7;
      margin-bottom: 18px;
      flex-grow: 1;
      font-family: 'Cairo', sans-serif;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .course-meta {
      display: flex;
      justify-content: space-between;
      padding-top: 15px;
      border-top: 1px solid #f0f0f0;
      margin-bottom: 18px;
    }

    .meta-item {
      display: flex;
      align-items: center;
      gap: 6px;
      color: #666;
      font-size: 13px;
    }

    .meta-item i {
      color: #235560;
      font-size: 14px;
    }

    .btn-course {
      background: linear-gradient(135deg, #235560 0%, #2d6e7c 100%);
      color: white;
      padding: 13px;
      border-radius: 8px;
      text-align: center;
      font-weight: bold;
      text-decoration: none;
      display: block;
      transition: all 0.3s ease;
      border: none;
      width: 100%;
      font-size: 15px;
      box-shadow: 0 3px 10px rgba(35, 85, 96, 0.2);
    }

    .btn-course:hover {
      background: linear-gradient(135deg, #1f4148 0%, #235560 100%);
      transform: translateY(-2px);
      box-shadow: 0 5px 18px rgba(35, 85, 96, 0.35);
      color: white;
      text-decoration: none;
    }

    .course-actions {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .btn-details {
      background: white;
      border: 2px solid #e0e0e0;
      color: #2d4d53;
      padding: 12px;
      border-radius: 8px;
      font-weight: 600;
      text-align: center;
      width: 100%;
      font-size: 15px;
      transition: all 0.3s ease;
      text-decoration: none;
      display: block;
    }

    .btn-details:hover {
      background: #f8f8f8;
      border-color: #235560;
      color: #235560;
      transform: translateY(-1px);
      text-decoration: none;
    }

    .course-price {
      font-weight: bold;
      color: #2d4d53;
      font-size: 24px;
      text-align: left;
      margin-bottom: 15px;
      font-family: 'Cairo', sans-serif;
    }

    .course-price i {
      font-size: 18px;
      color: #666;
      margin-left: 5px;
    }

    .courses-header {
      padding: 80px 0 60px;
      text-align: center;
    }

    .courses-header h1 {
      font-size: 48px;
      font-weight: bold;
      color: #2d4d53;
      margin-bottom: 20px;
      font-family: 'Cairo', sans-serif;
    }

    .courses-header p {
      font-size: 18px;
      color: #666;
      max-width: 700px;
      margin: 0 auto;
      line-height: 1.8;
      font-family: 'Cairo', sans-serif;
    }

    .courses-section {
      padding: 40px 0 80px;
      background: #f5f4ec;
    }

    .modal-course .modal-header {
      background: linear-gradient(135deg, #235560 0%, #2d6e7c 100%);
      color: #fff;
      border-top-left-radius: 8px;
      border-top-right-radius: 8px;
      padding: 20px 25px;
    }

    .modal-course .modal-title {
      font-weight: 700;
      font-size: 22px;
    }

    .modal-course .close {
      color: #fff;
      opacity: 1;
      font-size: 28px;
    }

    .modal-course .modal-body {
      padding: 25px 30px;
      max-height: 65vh;
      overflow-y: auto;
    }

    .modal-course .modal-footer {
      border-top: 1px solid #e5e5e5;
      padding: 18px 25px;
      background: #f7f9fa;
      display: flex;
      justify-content: flex-start;
      gap: 20px;
    }

    .course-details {
      font-family: 'Cairo', sans-serif;
      color: #2d4d53;
    }

    .course-details .detail-intro p {
      font-size: 16px;
      line-height: 1.8;
      margin-bottom: 15px;
    }

    .course-details .detail-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 25px;
    }

    .course-details .detail-tags span {
      background: #eef5f6;
      color: #235560;
      padding: 8px 16px;
      border-radius: 30px;
      font-size: 13px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-weight: 600;
    }

    .course-details .detail-section {
      margin-bottom: 25px;
    }

    .course-details .section-title {
      font-size: 18px;
      font-weight: 700;
      margin-bottom: 12px;
    }

    .course-details .detail-list {
      padding-right: 20px;
      margin-bottom: 0;
    }

    .course-details .detail-list li {
      line-height: 1.8;
      margin-bottom: 8px;
      color: #4b5d60;
    }

    .course-details .detail-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }

    .course-details .detail-grid h5 {
      font-size: 16px;
      font-weight: 700;
      margin-bottom: 8px;
      color: #235560;
    }

    .course-details .detail-grid p {
      margin: 0;
      line-height: 1.6;
      color: #4b5d60;
    }

    .course-price {
      font-weight: 700;
      color: #2d6e7c;
      font-size: 18px;
      text-align: center;
    }

    .modal-course .btn-start-course {
      min-width: 160px;
      font-weight: 700;
      border-radius: 40px;
      padding: 10px 26px;
    }

    @media (max-width: 767px) {
      .modal-course .modal-body {
        max-height: none;
      }

      .modal-course .modal-dialog {
        margin: 20px;
      }

      .course-details .detail-tags {
        flex-direction: column;
        align-items: flex-start;
      }

      .modal-course .modal-footer {
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
      }
    }
  </style>
</head>

<body>
  <?php require_once 'includes/navbar.php'; ?>

  <header class="academy-hero">
    <div class="overlay"></div>
    <div class="container h-100">
      <div class="row h-100">
        <div class="col-md-8 col-md-offset-2 text-center hero-copy">
          <h1 class="animate__animated animate__fadeInDown" style="font-family: 'Cairo', sans-serif;">أكاديمية إشترى</h1>
          <p class="lead animate__animated animate__fadeInUp animate__delay-1s">
            استكشف مكتبتنا من الدورات المتخصصة التي صممت لمساعدتك على بناء وتطوير مشروعك بنجاح
          </p>
        </div>
      </div>
    </div>
  </header>

  <section class="courses-section">
    <div class="container">
      <div class="courses-header">
        <h1>الدورات المتاحة</h1>
        <p>اختر الدورة المناسبة لاحتياجاتك وابدأ رحلتك في التعلم والتطور المهني</p>
      </div>

      <div class="row">
        <?php foreach ($courses as $course): ?>
          <div class="col-md-4 col-sm-6">
            <div class="course-card">
              <div class="course-image-wrapper">
                <img src="<?php echo htmlspecialchars($course['image']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>" class="course-image">
                <span class="course-badge">جديد</span>
              </div>
              <div class="course-body">
                <h3 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h3>
                <div class="course-instructor">
                  <i class="fa fa-user"></i>
                  <?php echo htmlspecialchars($course['instructor']); ?>
                </div>
                <?php if (!empty($course['rating'])): ?>
                  <div class="course-rating">
                    <span class="rating-number"><?php echo $course['rating']; ?></span>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star-half-o"></i>
                    <span class="rating-count">(<?php echo $course['reviews_count'] ?? $course['reviews'] ?? 0; ?>)</span>
                  </div>
                <?php endif; ?>
                <p class="course-description"><?php echo htmlspecialchars($course['description']); ?></p>
                <div class="course-meta">
                  <div class="meta-item">
                    <i class="fa fa-clock-o"></i>
                    <span><?php echo htmlspecialchars($course['duration']); ?></span>
                  </div>
                  <div class="meta-item">
                    <i class="fa fa-play-circle"></i>
                    <span><?php echo htmlspecialchars($course['lessons_count'] ?? $course['lessons'] ?? '0 دروس'); ?></span>
                  </div>
                </div>
                <div class="course-actions">
                  <?php if (!empty($course['price'])): ?>
                    <div class="course-price"><i class="fa fa-tag"></i> <?php echo number_format($course['price'], 2); ?> ج.م</div>
                  <?php endif; ?>
                  <a href="course-details.php?id=<?php echo htmlspecialchars($course['course_id']); ?>" class="btn-details">
                    التفاصيل الكاملة
                  </a>
                  <a href="checkout.php?course_id=<?php echo htmlspecialchars($course['course_id']); ?>" class="btn-course">
                    <i class="fa fa-shopping-cart"></i> اشترك الآن
                  </a>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="cta-section">
    <div class="container text-center">
      <h2>هل لديك دورة تريد مشاركتها؟</h2>
      <p>انضم إلى فريقنا من المدربين وشارك خبرتك مع الآلاف من رواد الأعمال</p>
      <a class="btn btn-primary btn-lg" href="mailto:academy@eshterybusiness.com">انضم كمدرب</a>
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
</body>
</html>