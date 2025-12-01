<?php
@include 'config.php';
session_start();

// تحقق من تسجيل الدخول
if (!isset($_SESSION['user_name'])) {
    header('location:login.php');
    exit();
}

// الحصول على اسم المستخدم والبريد الإلكتروني ورقم الهاتف من الجلسة
$user_name = $_SESSION['user_name'];
$user_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';
$user_phone = isset($_SESSION['user_phone']) ? $_SESSION['user_phone'] : '';

// التعامل مع إرسال النموذج
if (isset($_POST['submit'])) {
    // تنظيف المدخلات لتجنب هجمات حقن SQL
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $Type = mysqli_real_escape_string($conn, trim($_POST['Type']));
    $Status = mysqli_real_escape_string($conn, trim($_POST['Status']));
    $Project_date = mysqli_real_escape_string($conn, trim($_POST['Project_date']));
    $Location = mysqli_real_escape_string($conn, trim($_POST['Location']));
    $Financial_Information = mysqli_real_escape_string($conn, trim($_POST['Financial_Information']));
    $Selling_Price = mysqli_real_escape_string($conn, trim($_POST['Selling_Price']));
    $Monthly_Revenue = mysqli_real_escape_string($conn, trim($_POST['Monthly_Revenue']));
    $Monthly_Expenses = mysqli_real_escape_string($conn, trim($_POST['Monthly_Expenses']));
    $Monthly_Profit = mysqli_real_escape_string($conn, trim($_POST['Monthly_Profit']));
    $Additional_Details = mysqli_real_escape_string($conn, trim($_POST['Additional_Details']));
    $Project_Overview = mysqli_real_escape_string($conn, trim($_POST['Project_Overview']));
    $Reason_for_Sale = mysqli_real_escape_string($conn, trim($_POST['Reason_for_Sale']));

    // التحقق من البيانات المدخلة
    if (empty($name) || empty($Type) || empty($Status) ||  empty($Project_date) || empty($Location) || empty($Financial_Information) || empty($Selling_Price) || empty($Monthly_Revenue) || empty($Monthly_Expenses) || empty($Monthly_Profit) || empty($Additional_Details) || empty($Project_Overview) || empty($Reason_for_Sale)) {
        $error[] = 'من فضلك املئ جميع البيانات';
    }

    // التحقق من checkbox
    if (!isset($_POST['checkbox']) || $_POST['checkbox'] != 'on') {
        $error[] = 'يجب الموافقة على الشروط والأحكام';
    }

    // التعامل مع رفع الصور
    $project_images = [];
    if (isset($_FILES['project_images']) && $_FILES['project_images']['error'][0] == 0) {
        $total_files = count($_FILES['project_images']['name']);
        for ($i = 0; $i < $total_files; $i++) {
            $image_tmp = $_FILES['project_images']['tmp_name'][$i];
            $image_name = $_FILES['project_images']['name'][$i];
            $image_size = $_FILES['project_images']['size'][$i];
            $image_type = $_FILES['project_images']['type'][$i];

            // تحديد المجلد الذي سيتم تخزين الصور فيه
            $upload_dir = 'uploads/';
            $image_path = $upload_dir . basename($image_name);

            // التحقق من نوع الصورة
            if (in_array($image_type, ['image/jpeg', 'image/png', 'image/gif'])) {
                if (move_uploaded_file($image_tmp, $image_path)) {
                    // إضافة المسار إلى المصفوفة
                    $project_images[] = $image_path;
                } else {
                    $error[] = 'حدث خطأ أثناء رفع الصورة.';
                }
            } else {
                $error[] = 'الرجاء رفع صورة بصيغة JPEG أو PNG أو GIF.';
            }
        }
    }

    // إذا تم رفع الصور بنجاح، تخزين المسارات في قاعدة البيانات
    if (empty($error)) {
        // تحويل مصفوفة الصور إلى سلسلة مفصولة بفواصل لتخزينها في قاعدة البيانات
        $images = implode(',', $project_images);

        if (empty($user_email)) {
            $error[] = 'البريد الإلكتروني غير موجود في الجلسة';
        } else {
            // استعلام الإدخال باستخدام prepared statements
            $insert_user = "INSERT INTO company (name, Project_Overview, Type, Status,Project_date, Location, Financial_Information, Selling_Price, Monthly_Revenue, Monthly_Expenses, Monthly_Profit, Additional_Details, Reason_for_Sale, user_name, user_email, user_phone, project_image) 
            VALUES ('$name', '$Project_Overview', '$Type', '$Status','$Project_date', '$Location', '$Financial_Information', '$Selling_Price', '$Monthly_Revenue', '$Monthly_Expenses', '$Monthly_Profit', '$Additional_Details', '$Reason_for_Sale', '$user_name', '$user_email', '$user_phone', '$images')";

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

               // Display success message if user is registered successfully
      if(isset($success_msg)){
        echo '<span class="success-msg">'.$success_msg.'</span>';
     }
 
              if (isset($error)) {
                  foreach ($error as $err) {
                      echo '<span class="error-msg">' . $err . '</span>';
                  }
              }
            ?>
            <input type="text" id="name" name="name" placeholder="اسم المشروع" class="form-control" required>
            <input type="text" id="Project_Overview" name="Project_Overview" class="form-control" placeholder="وصف موجز للمشروع" required>
    
            <select name="Type" id="Type" class="form-select" aria-label="Default select example" required>
    <option selected disabled value="">تصنيف المشروع</option>
    <option value="Restaurant">مطعم</option>
    <option value="Cafe">مقهى</option>
    <option value="Store">متجر</option>
    <option value="Supermarket">سوبر ماركت</option>
    <option value="Factory">مصنع</option>
    <option value="Company">شركة</option>
    <option value="Startup">شركة ناشئة</option>
    <option value="E-commerce project">مشروع إلكتروني</option>
    <option value="Mobile Application">تطبيق إلكتروني</option>
    <option value="Website">موقع إلكتروني</option>
    <option value="Service Project">مشروع خدمي</option>
    <option value="Tourism Project">مشروع سياحي</option>
    <option value="Agricultural Project">مشروع زراعي</option>
    <option value="Industrial Project">مشروع صناعي</option>
    <option value="Commercial Project">مشروع تجاري</option>
    <option value="Educational Project">مشروع تعليمي</option>
    <option value="Health Project (Clinic/Medical Center)">مشروع صحي (عيادة/مركز طبي)</option>
    <option value="Beauty Project">مشروع في مجال التجميل</option>
    <option value="Logistics Project">مشروع لوجستي</option>
    <option value="Investment Project">مشروع استثماري</option>
    <option value="Real Estate (Land, Buildings)">عقارات (أراضٍ، مبانٍ)</option>
    <option value="Partnership Project">مشروع شراكة</option>
    <option value="Transport Project">مشروع في مجال النقل</option>
    <option value="Technology Project">مشروع في مجال التكنولوجيا</option>
    <option value="Other">أخرى</option>
  </select>

  <select name="Status" id="Status" class="form-select" required>
  <option selected disabled value="">حاله المشروع</option>
  <option value="Idea Stage">فكرة (Idea Stage)</option>
  <option value="Startup">بدء التشغيل (Startup)</option>
  <option value="Established Business">مشروع قائم (Established Business)</option>
  <option value="Inactive Business">مشروع متوقف (Inactive Business)</option>
  <option value="Other">أخرى (Other)</option>
</select>
<input type="date" id="Project_date" name="Project_date" class="form-control" placeholder="تاريخ انشاء المشروع" required>

            <select class="form-select" aria-label="Default select example" id="Location" name="Location" required>
              <option selected disabled value="">اختار المنطقة</option>
              <option value="أسوان">أسوان ، مَصر</option>
              <option value="أسيوط">أسيوط ، مَصر</option>
              <option value="الأقصر">الأقصر ، مَصر</option>
              <option value="الإسكندرية">الإسكندرية ، مَصر</option>
              <option value="الإسماعيلية">الإسماعيلية ، مَصر</option>
              <option value="البحر الأحمر">البحر الأحمر ، مَصر</option>
              <option value="البحيرة">البحيرة ، مَصر</option>
              <option value="الجيزة">الجيزة ، مَصر</option>
              <option value="الدقهلية">الدقهلية ، مَصر</option>
              <option value="السويس">السويس ، مَصر</option>
              <option value="الشرقية">الشرقية ، مَصر</option>
              <option value="الغربية">الغربية ، مَصر</option>
              <option value="الفيوم">الفيوم ، مَصر</option>
              <option value="القاهرة">القاهرة ، مَصر</option>
              <option value="القليوبية">القليوبية ، مَصر</option>
              <option value="المنوفية">المنوفية ، مَصر</option>
              <option value="المنيا">المنيا ، مَصر</option>
              <option value="الوادي الجديد">الوادي الجديد ، مَصر</option>
              <option value="بني سويف">بني سويف ، مَصر</option>
              <option value="بورسعيد">بورسعيد ، مَصر</option>
              <option value="جنوب سيناء">جنوب سيناء ، مَصر</option>
              <option value="دمياط">دمياط ، مَصر</option>
              <option value="سوهاج">سوهاج ، مَصر</option>
              <option value="قنا">قنا ، مَصر</option>
              <option value="كفر الشيخ">كفر الشيخ ، مَصر</option>
              <option value="مطروح">مطروح ، مَصر</option>
            </select>

            <input class="form-control" type="text" id="Financial_Information" name="Financial_Information" placeholder="الموقع الالكتروني" required>
          
            <div class="input-group">
  <input class="form-control custom-width" type="tel" id="Selling_Price" name="Selling_Price" placeholder="سعر البيع المطلوب" required pattern="^[0-9]*$" title="الرجاء إدخال أرقام فقط">
  <span class="input-group-text">ج.م</span>
</div>

  <div class="input-group">
  
  <input class="form-control custom-width" type="tel" id="Monthly_Revenue" name="Monthly_Revenue" placeholder="متوسط الايرادات الشهريه" required pattern="^[0-9]*$" title="الرجاء إدخال أرقام فقط">

  <span class="input-group-text">ج.م</span>
</div>

  <div class="input-group">
    <input class="form-control custom-width" type="tel" id="Monthly_Expenses" name="Monthly_Expenses" placeholder="متوسط المصروفات الشهريه" required pattern="^[0-9]*$" title="الرجاء إدخال أرقام فقط">
    <span class="input-group-text">ج.م</span>
</div>



<div class="input-group">
  <input class="form-control custom-width" type="tel" id="Monthly_Profit" name="Monthly_Profit" placeholder="صافي الارباح الشهريه" required pattern="^[0-9]*$" title="الرجاء إدخال أرقام فقط">

  <span class="input-group-text">ج.م</span>
</div>

            <input class="form-control" type="text" id="Additional_Details" name="Additional_Details" placeholder="تفاصيل اضافيه" required>
          
            <select class="form-select" aria-label="Default select example" id="Reason_for_Sale" name="Reason_for_Sale" required>
              <option selected disabled value="">السبب الرئيسي لبيع المشروع</option>
              <option value="Expansion">التوسع</option>
              <option value="Changing the line of business">تغيير مجال العمل</option>
              <option value="Special circumstances">ظروف خاصه</option>
            </select>
            
            <label class="form-select"  for="file-upload" class="custom-file-upload">تحميل الصور</label>
            <input class="form-control" type="file" id="file-upload" name="project_images[]" accept="image/*" multiple required>

            <div class="tacbox">
              <input id="checkbox" type="checkbox" id="checkbox" name="checkbox" required>
              <label for="checkbox"> I agree to these <a href="Terms.php">Terms and Conditions</a>.</label>
            </div>
            
            <input type="submit" name="submit" value="سجل الان" class="form-btn">
            <a href="logout.php" class="btn">تسجيل الخروج</a>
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
            <h3 class="font-medium leading-tight">لماذا تعرض مشروعك على منصة "إشترى بيزنس"؟</h3>
            <p class="text-sm">نحن في "إشترى بيزنس" نؤمن بأن لكل مشروع المشتري المثالي. سواء كنت تبيع لتطوير عملك، أو للانتقال إلى مغامرة جديدة، أو حتى للتقاعد، منصتنا تربط مشروعك بالجمهور المناسب</p>
        </li>
        <li class="mb-10 ms-6">
            <span class="absolute flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full -start-4 ring-4 ring-white dark:ring-gray-900 dark:bg-gray-700">
                <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 16">
                    <path d="M18 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2ZM6.5 3a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3.014 13.021l.157-.625A3.427 3.427 0 0 1 6.5 9.571a3.426 3.426 0 0 1 3.322 2.805l.159.622-6.967.023ZM16 12h-3a1 1 0 0 1 0-2h3a1 1 0 0 1 0 2Zm0-3h-3a1 1 0 1 1 0-2h3a1 1 0 1 1 0 2Zm0-3h-3a1 1 0 1 1 0-2h3a1 1 0 1 1 0 2Z"/>
                </svg>
            </span>
            <h3 class="font-medium leading-tight">ماذا نقدم؟</h3>
            <p class="text-sm">🔑 عرض أي نوع من المشاريع: <br> 
            من المطاعم إلى التجزئة، المتاجر الإلكترونية إلى التصنيع،  <br>أو حتى المشاريع الخدمية والضيافة، نرحب بجميع الصناعات.</p>
        </li>
        <li class="mb-10 ms-6">
            <span class="absolute flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full -start-4 ring-4 ring-white dark:ring-gray-900 dark:bg-gray-700">
                <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                    <path d="M16 1h-3.278A1.992 1.992 0 0 0 11 0H7a1.993 1.993 0 0 0-1.722 1H2a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2Zm-3 14H5a1 1 0 0 1 0-2h8a1 1 0 0 1 0 2Zm0-4H5a1 1 0 0 1 0-2h8a1 1 0 1 1 0 2Zm0-5H5a1 1 0 0 1 0-2h2V2h4v2h2a1 1 0 1 1 0 2Z"/>
                </svg>
            </span>
            <h3 class="font-medium leading-tight">بيع جميع الفرص:</h3>
            <p class="text-sm">مشاريع قائمة تحقق دخلًا فعليًا <br>
فرص عقارية مرتبطة بالمشاريع <br>
أصول المشاريع المغلقة الجاهزة لبدء التشغيل <br>
فرص مبتكرة للمشاريع الناشئة</p>
        </li>
        <li class="ms-6">
            <span class="absolute flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full -start-4 ring-4 ring-white dark:ring-gray-900 dark:bg-gray-700">
                <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                    <path d="M16 1h-3.278A1.992 1.992 0 0 0 11 0H7a1.993 1.993 0 0 0-1.722 1H2a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2ZM7 2h4v3H7V2Zm5.7 8.289-3.975 3.857a1 1 0 0 1-1.393 0L5.3 12.182a1.002 1.002 0 1 1 1.4-1.436l1.328 1.289 3.28-3.181a1 1 0 1 1 1.392 1.435Z"/>
                </svg>
            </span>
            <h3 class="font-medium leading-tight">كيف يعمل؟</h3>
            <p class="text-sm">📋 أنشئ إعلانك في دقائق.<br>
🌐 اجذب اهتمام عدد كبير من المشترين المحتملين.<br>
💼 أتمم صفقتك بشكل أسرع من خلال عمليتنا المبسطة</p>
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

<script>
        // دالة لتحميل البيانات من localStorage إلى الحقول
        function loadData() {
            if (localStorage.getItem('name')) {
                document.getElementById('name').value = localStorage.getItem('name');
            }
            if (localStorage.getItem('Project_Overview')) {
                document.getElementById('Project_Overview').value = localStorage.getItem('Project_Overview');
            }
            if (localStorage.getItem('Type')) {
                document.getElementById('Type').value = localStorage.getItem('Type');
            }
            if (localStorage.getItem('Status')) {
                document.getElementById('Status').value = localStorage.getItem('Status');
            }
            if (localStorage.getItem('Project_date')) {
                document.getElementById('Project_date').value = localStorage.getItem('Project_date');
            }
            if (localStorage.getItem('Location')) {
                document.getElementById('Location').value = localStorage.getItem('Location');
            }
        
        if (localStorage.getItem('Financial_Information')) {
                document.getElementById('Financial_Information').value = localStorage.getItem('Financial_Information');
            }
        
        if (localStorage.getItem('Selling_Price')) {
                document.getElementById('Selling_Price').value = localStorage.getItem('Selling_Price');
            }
             
        if (localStorage.getItem('Monthly_Revenue')) {
                document.getElementById('Monthly_Revenue').value = localStorage.getItem('Monthly_Revenue');
            }
             
        if (localStorage.getItem('Monthly_Expenses')) {
                document.getElementById('Monthly_Expenses').value = localStorage.getItem('Monthly_Expenses');
            }
             
        if (localStorage.getItem('Monthly_Profit')) {
                document.getElementById('Monthly_Profit').value = localStorage.getItem('Monthly_Profit');
            }
            if (localStorage.getItem('Additional_Details')) {
                document.getElementById('Additional_Details').value = localStorage.getItem('Additional_Details');
            }
            if (localStorage.getItem('Reason_for_Sale')) {
                document.getElementById('Reason_for_Sale').value = localStorage.getItem('Reason_for_Sale');
            }
            if (localStorage.getItem('checkbox')) {
                document.getElementById('checkbox').value = localStorage.getItem('checkbox');
            }
        }
        

        // دالة لحفظ البيانات في localStorage عند التعديل
        function saveData() {
            localStorage.setItem('name', document.getElementById('name').value);
            localStorage.setItem('Project_Overview', document.getElementById('Project_Overview').value);
            localStorage.setItem('Type', document.getElementById('Type').value);
            localStorage.setItem('Status', document.getElementById('Status').value);
            localStorage.setItem('Project_date', document.getElementById('Project_date').value);
            localStorage.setItem('Location', document.getElementById('Location').value);
            localStorage.setItem('Financial_Information', document.getElementById('Financial_Information').value);
            localStorage.setItem('Selling_Price', document.getElementById('Selling_Price').value);
            localStorage.setItem('Monthly_Revenue', document.getElementById('Monthly_Revenue').value);
            localStorage.setItem('Monthly_Expenses', document.getElementById('Monthly_Expenses').value);
            localStorage.setItem('Monthly_Profit', document.getElementById('Monthly_Profit').value);
            localStorage.setItem('Additional_Details', document.getElementById('Additional_Details').value);
            localStorage.setItem('Reason_for_Sale', document.getElementById('Reason_for_Sale').value);
            localStorage.setItem('checkbox', document.getElementById('checkbox').value);
        }

        // عند تعديل أي حقل، يتم حفظ البيانات تلقائيًا
        document.getElementById('name').addEventListener('input', saveData);
        document.getElementById('Project_Overview').addEventListener('input', saveData);
        document.getElementById('Type').addEventListener('input', saveData);
        document.getElementById('Status').addEventListener('input', saveData);
        document.getElementById('Project_date').addEventListener('input', saveData);
        document.getElementById('Location').addEventListener('input', saveData);
        document.getElementById('Financial_Information').addEventListener('input', saveData);
        document.getElementById('Selling_Price').addEventListener('input', saveData);
        document.getElementById('Monthly_Revenue').addEventListener('input', saveData);
        document.getElementById('Monthly_Expenses').addEventListener('input', saveData);
        document.getElementById('Monthly_Profit').addEventListener('input', saveData);
        document.getElementById('Additional_Details').addEventListener('input', saveData);
        document.getElementById('Reason_for_Sale').addEventListener('input', saveData);
        document.getElementById('checkbox').addEventListener('input', saveData);
        window.onload = loadData;
        </script>
</body>



</html>