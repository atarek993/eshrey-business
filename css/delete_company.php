<?php
@include 'config.php';

session_start();


if(!isset($_SESSION['admin_name'])){
   header('location:login.php');
}


if(isset($_GET['id'])){
   $company_id = $_GET['id'];


   $query = "DELETE FROM company WHERE id = '$company_id'";
   
   if(mysqli_query($conn, $query)){
 
      header('location:admin_page.php');
   } else {
      echo "Error: " . mysqli_error($conn);
   }
} else {
   echo "No company ID provided!";
}
?>
