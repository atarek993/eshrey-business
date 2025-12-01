<?php
@include 'config.php';
session_start();

// تحقق من تسجيل الدخول
if (!isset($_SESSION['user_name'])) {
    header('location:loginM.php');
    exit();
}

// الحصول على اسم المستخدم والبريد الإلكتروني ورقم الهاتف من الجلسة
$user_name = $_SESSION['user_name'];
$user_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';
$user_phone = isset($_SESSION['user_phone']) ? $_SESSION['user_phone'] : '';

// التعامل مع إرسال النموذج
if (isset($_POST['submit'])) {
    // تنظيف المدخلات لتجنب هجمات حقن SQL
    $details = mysqli_real_escape_string($conn, trim($_POST['details']));
    $country = mysqli_real_escape_string($conn, trim($_POST['country']));
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));
    $project_type = mysqli_real_escape_string($conn, trim($_POST['project_type']));
    $budget = mysqli_real_escape_string($conn, trim($_POST['budget']));
    $project_preference = mysqli_real_escape_string($conn, trim($_POST['project_preference']));
    $additional_requirements = mysqli_real_escape_string($conn, trim($_POST['additional_requirements']));

    // التحقق من البيانات المدخلة
    if (empty($details) || empty($country) || empty($city) || empty($project_type) || empty($budget) || empty($project_preference)) {
        $error[] = 'من فضلك املأ جميع الحقول المطلوبة';
    }

    // التحقق من checkbox
    if (!isset($_POST['checkbox']) || $_POST['checkbox'] != 'on') {
        $error[] = 'يجب الموافقة على الشروط والأحكام';
    }

    if (empty($error)) {
        if (empty($user_email)) {
            $error[] = 'البريد الإلكتروني غير موجود في الجلسة';
        } else {
            // استعلام الإدخال باستخدام prepared statements
            $insert_user = "INSERT INTO buyer (details, user_name, user_email, user_phone, country, city, project_type, budget, project_preference, additional_requirements) 
            VALUES ('$details', '$user_name', '$user_email', '$user_phone', '$country', '$city', '$project_type', '$budget', '$project_preference', '$additional_requirements')";

            // التحقق من نجاح الاستعلام
            if (mysqli_query($conn, $insert_user)) {
                $success_msg = "تم تسجيلك بنجاح! يمكنك الآن استكشاف المنصة والبدء في إدراج مشروعك.";
            } else {
                echo "فشل في إدخال البيانات: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>user page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/stylee.css">
   
    <style>
        .form-control.custom-width {
        background-color: white !important;
        color: black; /* يمكنك تعديل اللون حسب رغبتك */
    }

    /* إزالة اللون الرمادي من النص "ج.م" */
    .input-group-text {
        background-color: white !important; /* خلفية بيضاء */
        color: black; /* لون النص */
        border: none !important;
    }
        
        .form-control {
      position: relative;
      padding-right: 30px; /* مساحة للسهم */
    }
    .error-msg {
        color: red;
        font-size: 16px;
        margin-bottom: 10px;
        text-align: center;
        padding: 10px;
        border: 1px solid red;
        background-color: #f8d7da;
        border-radius: 5px;
    }


          .success-msg {
   color: green;
   font-size: 18px;
   margin-bottom: 10px;
}
        .img1 {
            width: 50%;
        }
        .img1 img {
            width: 100%;
        }
    .custom-file-upload {
    display: inline-block;
    padding: 10px 20px;
    background-color: #EEEEEE;
    color:dimgray ;
    cursor: pointer;
    border-radius: 5px;
    width: 100%;
}


input[type="file"] {
    display: none;
}

    @media (max-width: 768px) {
        .content{
            margin-left: 20%;
        }
    }</style>
</head>

<body>
<div class="container-fluid">
  <div class="row">
    <!-- Form container -->
    <div class="col-12 col-md-6 col-sm-12">
      <div class="content">
        <h1 style="text-align:center">مرحبًا، <span><?php echo $_SESSION['user_name']; ?></span></h1>
        <div class="form-container">
          <form action="" method="post" class="row needs-validation" enctype="multipart/form-data" novalidate>
            <h3>وصف موجز للمشروع</h3>
            <?php
              if (isset($success_msg)){
                echo '<span class="success-msg">'.$success_msg.'</span>';
              }

              if (isset($error)) {
                  foreach ($error as $err) {
                      echo '<span class="error-msg">' . $err . '</span>';
                  }
              }
            ?>
            <input type="text" id="details" name="details" placeholder="تفاصيل المشروع" class="form-control" required>
            
            <!-- Country Dropdown -->
            <select name="country" class="form-control" required>
                <option value="">اختر الدولة</option>
                <option value="مصر">مصر</option>
                <option value="الإمارات">الإمارات</option>
                <option value="السعودية">السعودية</option>
                <option value="الكويت">الكويت</option>
                <!-- Add other countries here -->
            </select>
            
            <!-- City Input -->
            <input type="text" id="city" name="city" placeholder="المدينة" class="form-control" required>
            
            <!-- Project Type -->
            <select name="project_type" class="form-control" required>
                <option value="">اختر نوع المشروع</option>
                <option value="تجارية">تجارية</option>
                <option value="صناعية">صناعية</option>
                <option value="تقنية">تقنية</option>
                <option value="خدمية">خدمية</option>
                <option value="أخرى">أخرى</option>
            </select>

            <!-- Budget -->
            <select name="budget" class="form-control" required>
                <option value="">اختر ميزانيتك</option>
                <option value="أقل من 100,000">أقل من 100,000</option>
                <option value="100,000 – 500,000">100,000 – 500,000</option>
                <option value="500,000 – 1,000,000">500,000 – 1,000,000</option>
                <option value="أكثر من 1,000,000">أكثر من 1,000,000</option>
            </select>

            <!-- Project Preference -->
            <select name="project_preference" class="form-control" required>
                <option value="">اختر نوع المشروع</option>
                <option value="مشاريع قائمة وناجحة">مشاريع قائمة وناجحة</option>
                <option value="مشاريع جديدة وقابلة للتطوير">مشاريع جديدة وقابلة للتطوير</option>
                <option value="لا فرق">لا فرق</option>
            </select>

            <!-- Additional Requirements -->
            <textarea name="additional_requirements" class="form-control" placeholder="هل لديك متطلبات إضافية؟" rows="4"></textarea>

            <div class="tacbox">
              <input id="checkbox" type="checkbox" name="checkbox" required>
              <label for="checkbox"> أوافق على <a href="Terms.php">الشروط والأحكام</a>.</label>
            </div>

            <input type="submit" name="submit" value="سجل الان" class="form-btn">
            <a href="logoutM.php" class="btn">تسجيل الخروج</a>
          </form>
        </div>
      </div>
    </div>



<!-- Sidebar or secondary content -->
<div class="col-12 col-md-6 col-sm-12" style="background-color:#132E3F; border: 2px solid #ffffff; border-radius: 15px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
   <img class="img1" src="file.png" alt="" style="margin-bottom: 20px;"> <!-- الصورة فوق النص -->
   <ol class="relative ml-4 text-gray-500 border-s border-gray-200 dark:border-gray-700 dark:text-gray-400">                   
        <li class="mb-10 ms-6">            
            <span class="absolute flex items-center justify-center w-8 h-8 bg-green-200 rounded-full -start-4 ring-4 ring-white dark:ring-gray-900 dark:bg-green-900">
                <svg class="w-3.5 h-3.5 text-green-500 dark:text-green-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 12">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5.917 5.724 10.5 15 1.5"/>
                </svg>
            </span>
            <h3 class="font-medium leading-tight">ابدأ رحلتك اليوم – اكتشف مشروعك المثالي على منصة "إشترى بيزنس"</h3>
            <p class="text-sm">دعنا نساعدك في العثور على المشروع الذي يناسب طموحاتك وأهدافك الاستثمارية بسهولة وسرعة.</p>
        </li>
        <li class="mb-10 ms-6">
            <span class="absolute flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full -start-4 ring-4 ring-white dark:ring-gray-900 dark:bg-gray-700">
                <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 16">
                    <path d="M18 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2ZM6.5 3a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3.014 13.021l.157-.625A3.427 3.427 0 0 1 6.5 9.571a3.426 3.426 0 0 1 3.322 2.805l.159.622-6.967.023ZM16 12h-3a1 1 0 0 1 0-2h3a1 1 0 0 1 0 2Zm0-3h-3a1 1 0 1 1 0-2h3a1 1 0 1 1 0 2Zm0-3h-3a1 1 0 1 1 0-2h3a1 1 0 1 1 0 2Z"/>
                </svg>
            </span>
            <h3 class="font-medium leading-tight">لماذا تختار الشراء عبر منصة "إشترى بيزنس"؟</h3>
            <p class="text-sm">نحن في "إشترى بيزنس" نؤمن بأن لكل مستثمر فرصة مثالية. سواء كنت تبحث عن مشروع قائم يحقق أرباحًا، أو فرصة استثمارية جديدة، أو حتى شراكة مبتكرة، منصتنا توفر لك الخيارات التي تحتاجها لاتخاذ القرار الصحيح.</p>
        </li>
        <li class="mb-10 ms-6">
            <span class="absolute flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full -start-4 ring-4 ring-white dark:ring-gray-900 dark:bg-gray-700">
                <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                    <path d="M16 1h-3.278A1.992 1.992 0 0 0 11 0H7a1.993 1.993 0 0 0-1.722 1H2a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2Zm-3 14H5a1 1 0 0 1 0-2h8a1 1 0 0 1 0 2Zm0-4H5a1 1 0 0 1 0-2h8a1 1 0 1 1 0 2Zm0-5H5a1 1 0 0 1 0-2h2V2h4v2h2a1 1 0 1 1 0 2Z"/>
                </svg>
            </span>
            <h3 class="font-medium leading-tight">ماذا نقدم؟</h3>
            <p class="text-sm">🔑 مجموعة واسعة من المشاريع:<br>
            مشاريع قائمة بمختلف أنواعها: المطاعم، المتاجر الإلكترونية، المصانع، الخدمات، وغيرها.<br>
            فرص عقارية مرتبطة بالمشاريع، مثل الأراضي المخصصة للاستثمار.<br>
            مشاريع صغيرة ومتوسطة تناسب جميع الميزانيات.</p>
        </li>
        <li class=" mb-10 ms-6">
            <span class="absolute flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full -start-4 ring-4 ring-white dark:ring-gray-900 dark:bg-gray-700">
                <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                    <path d="M16 1h-3.278A1.992 1.992 0 0 0 11 0H7a1.993 1.993 0 0 0-1.722 1H2a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2ZM7 2h4v3H7V2Zm5.7 8.289-3.975 3.857a1 1 0 0 1-1.393 0L5.3 12.182a1.002 1.002 0 1 1 1.4-1.436l1.328 1.289 3.28-3.181a1 1 0 1 1 1.392 1.435Z"/>
                </svg>
            </span>
            <h3 class="font-medium leading-tight">💼 فرص شراكة واستثمار مبتكرة:</h3>
            <p class="text-sm">مشاريع تحتاج إلى شراكة لتنميتها.<br>
            فرص للاستحواذ على أصول جاهزة للتشغيل.<br>
</p>
        </li>
        <li class=" mb-10 ms-6">
            <span class="absolute flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full -start-4 ring-4 ring-white dark:ring-gray-900 dark:bg-gray-700">
                <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                    <path d="M16 1h-3.278A1.992 1.992 0 0 0 11 0H7a1.993 1.993 0 0 0-1.722 1H2a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2ZM7 2h4v3H7V2Zm5.7 8.289-3.975 3.857a1 1 0 0 1-1.393 0L5.3 12.182a1.002 1.002 0 1 1 1.4-1.436l1.328 1.289 3.28-3.181a1 1 0 1 1 1.392 1.435Z"/>
                </svg>
            </span>
            <h3 class="font-medium leading-tight">📊 تسهيل اتخاذ القرار:</h3>
            <p class="text-sm">تقارير شفافة عن المشروع: الأداء المالي، حجم السوق، والإمكانات المستقبلية.
            دعم من خبرائنا لتقييم المشاريع واختيار الأفضل.
            </p>
        </li>
        <li class=" mb-10 ms-6">
            <span class="absolute flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full -start-4 ring-4 ring-white dark:ring-gray-900 dark:bg-gray-700">
                <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                    <path d="M16 1h-3.278A1.992 1.992 0 0 0 11 0H7a1.993 1.993 0 0 0-1.722 1H2a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2ZM7 2h4v3H7V2Zm5.7 8.289-3.975 3.857a1 1 0 0 1-1.393 0L5.3 12.182a1.002 1.002 0 1 1 1.4-1.436l1.328 1.289 3.28-3.181a1 1 0 1 1 1.392 1.435Z"/>
                </svg>
            </span>
            <h3 class="font-medium leading-tight">كيف تبدأ؟</h3>
            <p class="text-sm">1️⃣ سجل حسابك كمشتري في دقائق. <br>
            2️⃣ استعرض المشاريع المتاحة بسهولة عبر منصتنا.<br>
            3️⃣ تواصل مباشرة مع أصحاب المشاريع لإتمام صفقاتك بثقة وسرعة.
</p>
        </li>
        <li class="ms-6">
            <span class="absolute flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full -start-4 ring-4 ring-white dark:ring-gray-900 dark:bg-gray-700">
                <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                    <path d="M16 1h-3.278A1.992 1.992 0 0 0 11 0H7a1.993 1.993 0 0 0-1.722 1H2a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2ZM7 2h4v3H7V2Zm5.7 8.289-3.975 3.857a1 1 0 0 1-1.393 0L5.3 12.182a1.002 1.002 0 1 1 1.4-1.436l1.328 1.289 3.28-3.181a1 1 0 1 1 1.392 1.435Z"/>
                </svg>
            </span>
            <h3 class="font-medium leading-tight">ابدأ استثمارك الآن!</h3>
            <p class="text-sm">
            انضم إلى آلاف المستثمرين الذين وجدوا فرصهم المثالية عبر منصة "إشترى بيزنس."
            🔗 سجل الآن لتبدأ رحلتك الاستثمارية. </p>
        </li>
    </ol>
</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script>
    // تحقق من إدخال الأرقام فقط
    document.querySelector('form').addEventListener('submit', function(event) {
        const numberFields = ['Selling_Price', 'Monthly_Revenue', 'Monthly_Expenses', 'Monthly_Profit'];
        let errorMessage = ''; // متغير لتخزين الرسالة

        for (let field of numberFields) {
            const input = document.querySelector(`[name="${field}"]`);
            if (!/^[0-9]*$/.test(input.value)) {
                errorMessage = 'الرجاء إدخال أرقام فقط في الحقول المخصصة للأرقام.';
                break; // إيقاف التكرار بمجرد العثور على خطأ
            }
        }

        // إذا تم العثور على رسالة خطأ، نعرضها في الصفحة
        if (errorMessage) {
            const errorDiv = document.createElement('div');
            errorDiv.classList.add('error-msg');
            errorDiv.textContent = errorMessage;
            
            // إضافة الرسالة تحت كلمة "وصف موجز للمشروع"
            const projectOverviewLabel = document.querySelector('h3');
            projectOverviewLabel.insertAdjacentElement('afterend', errorDiv); // إدراج الرسالة بعد العنوان
            event.preventDefault(); // إيقاف إرسال النموذج
        }
    });
</script>


      
    
        

     
</body>



</html>