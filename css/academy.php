<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Eshtrey Academy - إشترى أكاديمي</title>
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
</head>

<body>
  <?php
    $courses = [
      [
        "id" => "digital-marketing",
        "title" => "التسويق الرقمي",
        "description" => "استراتيجيات النمو عبر المنصات الرقمية",
        "videos" => [
          [
            "title" => "مقدمة إلى التسويق الرقمي",
            "duration" => "12:45",
            "src" => "video.mp4",
          ],
          [
            "title" => "إعلانات فيسبوك وإنستجرام",
            "duration" => "09:30",
            "src" => "https://cdn.coverr.co/videos/coverr-team-meeting-8472/1080p.mp4",
          ],
          [
            "title" => "تحليلات الأداء وقياس النتائج",
            "duration" => "15:10",
            "src" => "https://cdn.coverr.co/videos/coverr-working-late-6874/1080p.mp4",
          ],
        ],
      ],
      [
        "id" => "operations",
        "title" => "تشغيل وإدارة المشاريع",
        "description" => "إدارة العمليات وتوسيع نطاق العمل",
        "videos" => [
          [
            "title" => "بناء دليل العمليات",
            "duration" => "11:05",
            "src" => "https://cdn.coverr.co/videos/coverr-business-meeting-9070/1080p.mp4",
          ],
          [
            "title" => "إدارة فرق العمل",
            "duration" => "13:58",
            "src" => "https://cdn.coverr.co/videos/coverr-coaching-session-1080p/Tk4GvAYNMj",
          ],
          [
            "title" => "تحسين سلاسل التوريد",
            "duration" => "10:22",
            "src" => "https://cdn.coverr.co/videos/coverr-market-analysis-1080p/5hUpfUrV2a",
          ],
        ],
      ],
      [
        "id" => "finance",
        "title" => "التمويل والاستثمار",
        "description" => "قراءة القوائم المالية واتخاذ قرارات الاستثمار",
        "videos" => [
          [
            "title" => "تحليل القوائم المالية",
            "duration" => "08:40",
            "src" => "https://cdn.coverr.co/videos/coverr-stock-exchange-5568/1080p.mp4",
          ],
          [
            "title" => "تقييم الفرص الاستثمارية",
            "duration" => "14:12",
            "src" => "https://cdn.coverr.co/videos/coverr-business-analytics-2181/1080p.mp4",
          ],
          [
            "title" => "إدارة التدفقات النقدية",
            "duration" => "09:55",
            "src" => "https://cdn.coverr.co/videos/coverr-coffee-and-cash-flow-1080p/9apIGyNTLK",
          ],
        ],
      ],
    ];
  ?>
  <!--start navbar-->
  <nav class="navbar navbar navbar-inverse navbar-fixed-top">
    <div class="container">
      <div class="navbar-header">
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
          data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
        <a class="navbar-brand" href="index.php"><img src="images/logo copy.png" alt="Eshtery Business logo"></a>
      </div>

      <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
        <ul class="nav navbar-nav navbar-center">
          <li><a href="index.php">الرئيسية</a></li>
          <li><a href="index.php#head">سجل معنا</a></li>
          <li><a href="index.php#faq">ليه إشترى بيزنس</a></li>
          <li class="active"><a href="courses.php">أكاديمية<span class="sr-only">(current)</span></a></li>
          <li><a href="index.php#contact">اتصل بنا</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <!--end navbar-->

  <header class="academy-hero">
    <div class="overlay"></div>
    <div class="container h-100">
      <div class="row h-100">
        <div class="col-md-8 col-md-offset-2 text-center hero-copy">
          <h1 class="animate__animated animate__fadeInDown" style="font-family: 'Cairo', sans-serif;">أكاديمية إشترى</h1>
          <p class="lead animate__animated animate__fadeInUp animate__delay-1s">
            مكتبة تعليمية متكاملة لمساعدتك على بناء، تشغيل، وتنمية مشروعك من خلال دورات متخصصة يقدمها خبراء المجال.
          </p>
          <a href="#courses" class="btn btn-default btn-lg animate__animated animate__fadeInUp animate__delay-2s">ابدأ التعلم
            الآن</a>
        </div>
      </div>
    </div>
  </header>

  <section class="academy-content" id="courses" style="padding-top:100px;">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center">
          <h2 class="section-title">الدورات المتاحة</h2>
          <p class="section-subtitle">اختر الدورة المناسبة لك وابدأ في استكشاف المحتوى خطوة بخطوة.</p>
        </div>
      </div>

      <ul class="nav nav-tabs nav-justified" role="tablist">
        <?php foreach ($courses as $index => $course): ?>
          <li role="presentation" class="<?php echo $index === 0 ? 'active' : ''; ?>">
            <a href="#<?php echo $course['id']; ?>" aria-controls="<?php echo $course['id']; ?>" role="tab"
              data-toggle="tab">
              <strong><?php echo htmlspecialchars($course['title']); ?></strong>
              <div class="course-description"><?php echo htmlspecialchars($course['description']); ?></div>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="tab-content">
        <?php foreach ($courses as $index => $course): ?>
          <div role="tabpanel" class="tab-pane <?php echo $index === 0 ? 'active' : ''; ?>" id="<?php echo $course['id']; ?>">
            <div class="row">
              <div class="col-md-8">
                <div class="video-wrapper">
                  <video id="player-<?php echo $course['id']; ?>" class="academy-player <?php echo $index === 0 ? 'active-player' : ''; ?>" controls preload="none" poster="images/logo final.png">
                    <source src="<?php echo htmlspecialchars($course['videos'][0]['src']); ?>" type="video/mp4">
                    المتصفح الخاص بك لا يدعم تشغيل الفيديو.
                  </video>
                </div>
              </div>
              <div class="col-md-4">
                <div class="panel panel-default playlist">
                  <div class="panel-heading">
                    <h3 class="panel-title">قائمة الدروس</h3>
                  </div>
                  <ul class="list-group">
                    <?php foreach ($course['videos'] as $videoIndex => $video): ?>
                      <li class="list-group-item playlist-item <?php echo $videoIndex === 0 ? 'active' : ''; ?>"
                          data-video-src="<?php echo htmlspecialchars($video['src']); ?>"
                          data-target="#player-<?php echo $course['id']; ?>">
                        <div class="playlist-item-content">
                          <span class="lesson-title"><?php echo htmlspecialchars($video['title']); ?></span>
                          <span class="lesson-duration"><i class="fa fa-clock-o"></i> <?php echo htmlspecialchars($video['duration']); ?></span>
                        </div>
                      </li>
                    <?php endforeach; ?>
                  </ul>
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
      <h2>شاركنا محتوى جديد</h2>
      <p>هل لديك دورة أو محتوى تعليمي ترغب في إضافته إلى أكاديمية إشترى؟ تواصل مع فريقنا وسنعود إليك في أقرب وقت.</p>
      <a class="btn btn-primary btn-lg" href="mailto:academy@eshterybusiness.com">تواصل معنا</a>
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
      function loadVideo($item) {
        var src = $item.data('video-src');
        var target = $item.data('target');
        var $player = $(target);

        if (!$player.length || !src) {
          return;
        }

        $player.find('source').attr('src', src);
        $player[0].load();
        $player[0].play();
      }

      $('.playlist-item').on('click', function () {
        var $item = $(this);
        var targetPane = $item.closest('.tab-pane');

        targetPane.find('.playlist-item').removeClass('active');
        $item.addClass('active');

        loadVideo($item);
      });

      $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        var target = $(e.target).attr('href');
        var $pane = $(target);
        var $activeItem = $pane.find('.playlist-item.active');

        if ($activeItem.length) {
          loadVideo($activeItem);
        }
      });

      // Auto-play the first lesson of the initially active course
      var $initialPane = $('.tab-pane.active');
      if ($initialPane.length) {
        var $initialItem = $initialPane.find('.playlist-item').first();
        loadVideo($initialItem);
      }
    })(jQuery);
  </script>
</body>
</html>

