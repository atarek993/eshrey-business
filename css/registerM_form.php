<?php

@include 'config.php';

if(isset($_POST['submit'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $phone = mysqli_real_escape_string($conn, $_POST['phone']);
   $pass = md5($_POST['password']);
   $cpass = md5($_POST['cpassword']);
   $user_type = $_POST['user_type'];

   // Check if email already exists in the database
   $select = "SELECT * FROM user_form WHERE email = '$email'";
   $result = mysqli_query($conn, $select);

   if(mysqli_num_rows($result) > 0){
      // If email exists, show error message
      $error[] = 'البريد الإلكتروني موجود بالفعل!';
   } else {
      // If passwords do not match
      if($pass != $cpass){
         $error[] = 'كلمة المرور غير متطابقة!';
      } else {
         // Insert the new user into the database
         $insert = "INSERT INTO user_form(name, email, phone, password, user_type) 
                    VALUES('$name', '$email', '$phone', '$pass', '$user_type')";
         if (mysqli_query($conn, $insert)) {
            // If insertion is successful
            $success_msg = 'شكراً لك! تم التسجيل بنجاح!';
         } else {
            // If there is an error during insertion
            $error[] = 'فشل التسجيل! من فضلك حاول مرة أخرى.';
         }
      }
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

   <title>register form</title>

   <!-- custom css file link -->
   <link rel="stylesheet" href="css/stylee.css">

</head>
<style>
   .success-msg {
   color: green;
   font-size: 18px;
   margin-bottom: 10px;
}

</style>
<body>
   
<div class="form-container">
   <form action="" method="post">
      <h3>إنشاء حساب</h3>

      <?php
      // Display success message if user is registered successfully
      if(isset($success_msg)){
         echo '<span class="success-msg">'.$success_msg.'</span>';
      }

      // Display errors if any
      if(isset($error)){
         foreach($error as $error){
            echo '<span class="error-msg">'.$error.'</span>';
         };
      };
      ?>

      <input  class="form-control" type="text" name="name" required placeholder="إدخل الاسم الكامل">
      <input  class="form-control" type="email" name="email" required placeholder="إدخل البريد الإلكتروني">
      <input  class="form-control" type="tel" name="phone" required placeholder="إدخل رقم التليفون">
      <input  class="form-control" type="password" name="password" required placeholder="إدخل الباسورد">
      <input  class="form-control" type="password" name="cpassword" required placeholder="تأكيد الباسورد">
      <select  class="form-select" name="user_type">
         <option value="user">انضم كمشتري</option>
      </select>
      <input type="submit" name="submit" value="إنشاء حساب" class="form-btn">
      <p>لديك حساب بالفعل؟ <a href="loginM.php">تسجيل الدخول</a></p>
   </form>
</div>

</body>
</html>
