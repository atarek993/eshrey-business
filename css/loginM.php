<?php
@include 'config.php';
session_start();

if(isset($_POST['submit'])){

   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = md5($_POST['password']); // استخدام MD5 لتشفير كلمة المرور

   // استعلام للتحقق من بيانات المستخدم
   $select = "SELECT * FROM user_form WHERE email = '$email' AND password = '$pass'";
   $result = mysqli_query($conn, $select);

   if(mysqli_num_rows($result) > 0){
      $row = mysqli_fetch_array($result);

      // التحقق من نوع المستخدم وتخزين البيانات في الجلسة
      if($row['user_type'] == 'admin'){
         $_SESSION['admin_name'] = $row['name'];
         $_SESSION['admin_email'] = $row['email']; // تخزين البريد الإلكتروني في الجلسة
         header('location:admin_page.php');
      } elseif($row['user_type'] == 'user'){
         $_SESSION['user_name'] = $row['name'];
         $_SESSION['user_email'] = $row['email']; // تخزين البريد الإلكتروني في الجلسة
         $_SESSION['user_phone'] = $row['phone']; // تخزين رقم الهاتف في الجلسة
         header('location:userM_page.php');
      }
   } else {
      $error[] = 'البريد الإلكتروني أو كلمة المرور غير صحيحة!';
   }
};
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

   <title>login form</title>
   <link rel="stylesheet" href="css/stylee.css">
</head>
<body>
   
<div class="form-container">

   <form action="" method="post">
      <h3>تسجيل الدخول الآن</h3>
      <?php
      if(isset($error)){
         foreach($error as $error){
            echo '<span class="error-msg">'.$error.'</span>';
         };
      };
      ?>
      <input class="form-control" type="email" name="email" required placeholder="أدخل بريدك الإلكتروني">
      <input class="form-control" type="password" name="password" required placeholder="أدخل كلمة المرور">
      <input type="submit" name="submit" value="تسجيل الدخول الآن" class="form-btn">
      <p>  جديد في إشترى بيزنس؟ <a href="registerM_form.php"> أنشئ حسابك الآن</a></p>
   </form>

</div>

</body>
</html>

