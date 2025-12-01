<?php
@include 'config.php';

session_start();

// Ensure the user is an admin
if(!isset($_SESSION['admin_name'])){
   header('location:login.php');
   exit();
}

// If an ID is provided, fetch the data for the company
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch company data
    $query = "SELECT * FROM company WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $company = mysqli_fetch_assoc($result);

    if (!$company) {
        echo "No company found!";
        exit();
    }
}

// Handle form submission to update company
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get updated data from the form
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $financial_info = mysqli_real_escape_string($conn, $_POST['financial_info']);
    $selling_price = mysqli_real_escape_string($conn, $_POST['selling_price']);
    $monthly_revenue = mysqli_real_escape_string($conn, $_POST['monthly_revenue']);
    $monthly_expenses = mysqli_real_escape_string($conn, $_POST['monthly_expenses']);
    $monthly_profit = mysqli_real_escape_string($conn, $_POST['monthly_profit']);
    $additional_details = mysqli_real_escape_string($conn, $_POST['additional_details']);
    $Project_Overview = mysqli_real_escape_string($conn, $_POST['Project_Overview']);
    $reason_for_sale = mysqli_real_escape_string($conn, $_POST['reason_for_sale']);
    $owner = mysqli_real_escape_string($conn, $_POST['owner']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Update the company data in the database
    $update_query = "UPDATE company SET 
        name='$name', 
    Project_Overview='$Project_Overview',
        Type='$type', 
        Status='$status', 
        Location='$location', 
        Financial_Information='$financial_info', 
        Selling_Price='$selling_price', 
        Monthly_Revenue='$monthly_revenue', 
        Monthly_Expenses='$monthly_expenses', 
        Monthly_Profit='$monthly_profit', 
        Additional_Details='$additional_details', 
        Reason_for_Sale='$reason_for_sale', 
        user_name='$owner', 
        user_phone='$phone', 
        user_email='$email' 
        WHERE id='$id'";

    if (mysqli_query($conn, $update_query)) {
        // Redirect after success and stop further script execution
        header('location: admin_page.php'); 
        exit(); // Ensure no further output is sent after the header
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Company</title>
   <style>
      /* Basic Styling */
      body {
         font-family: Arial, sans-serif;
         background-color: #f9f9f9;
         margin: 0;
         padding: 0;
      }

      .container {
         max-width: 1200px;
         margin: 0 auto;
         padding: 20px;
         background-color: #fff;
         box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
         border-radius: 8px;
      }

      .content {
         margin-top: 30px;
      }

      h1 {
         color: #333;
         font-size: 24px;
         margin-bottom: 20px;
      }

      form {
         display: flex;
         flex-wrap: wrap;
      }

      label {
         width: 100%;
         margin-bottom: 8px;
         font-weight: bold;
      }

      input[type="text"], input[type="email"] {
         width: 100%;
         padding: 10px;
         margin-bottom: 20px;
         border: 1px solid #ddd;
         border-radius: 4px;
         box-sizing: border-box;
      }

      button[type="submit"] {
         padding: 10px 20px;
         background-color: #4CAF50;
         color: white;
         border: none;
         border-radius: 4px;
         cursor: pointer;
         font-size: 16px;
      }

      button[type="submit"]:hover {
         background-color: #45a049;
      }

      /* Responsive Design */
      @media (max-width: 768px) {
         .container {
            padding: 15px;
         }

         form {
            flex-direction: column;
         }

         input[type="text"], input[type="email"] {
            width: 100%;
         }

         button[type="submit"] {
            width: 100%;
         }
      }
   </style>
</head>
<body>

<div class="container">
   <div class="content">
      <h1>Update Company Data</h1>
      <form action="update_company.php?id=<?php echo $company['id']; ?>" method="POST">
         <label for="name">اسم المشروع</label>
         <input type="text" id="name" name="name" value="<?php echo $company['name']; ?>" required><br>

         <label for="Project_Overview"> وصف موجز للمشروع</label>
         <input type="text" id="Project_Overview" name="Project_Overview" value="<?php echo $company['Project_Overview']; ?>" required><br>
      
         <label for="type">تصنيف المشروع</label>
         <input type="text" id="type" name="type" value="<?php echo $company['Type']; ?>" required><br>

         <label for="status">حاله المشروع</label>
         <input type="text" id="status" name="status" value="<?php echo $company['Status']; ?>" required><br>

         <label for="location">موقع المشروع</label>
         <input type="text" id="location" name="location" value="<?php echo $company['Location']; ?>" required><br>

         <label for="financial_info">الموقع الالكتروني</label>
         <input type="text" id="financial_info" name="financial_info" value="<?php echo $company['Financial_Information']; ?>" required><br>

         <label for="selling_price">سعر البيع المطلوب</label>
         <input type="text" id="selling_price" name="selling_price" value="<?php echo $company['Selling_Price']; ?>" required><br>

         <label for="monthly_revenue">متوسط الايرادات الشهريه"</label>
         <input type="text" id="monthly_revenue" name="monthly_revenue" value="<?php echo $company['Monthly_Revenue']; ?>" required><br>

         <label for="monthly_expenses">متوسط المصروفات الشهريه</label>
         <input type="text" id="monthly_expenses" name="monthly_expenses" value="<?php echo $company['Monthly_Expenses']; ?>" required><br>

         <label for="monthly_profit">صافي الارباح الشهريه</label>
         <input type="text" id="monthly_profit" name="monthly_profit" value="<?php echo $company['Monthly_Profit']; ?>" required><br>

         <label for="additional_details">تفاصيل اضافيه</label>
         <input type="text" id="additional_details" name="additional_details" value="<?php echo $company['Additional_Details']; ?>" required><br>

        
         <label for="reason_for_sale">السبب الرئيسي لبيع المشروع</label>
         <input type="text" id="reason_for_sale" name="reason_for_sale" value="<?php echo $company['Reason_for_Sale']; ?>" required><br>

         <label for="owner">اسم البائع</label>
         <input type="text" id="owner" name="owner" value="<?php echo $company['user_name']; ?>" required><br>

         <label for="phone">رقم تليفون البائع</label>
         <input type="text" id="phone" name="phone" value="<?php echo $company['user_phone']; ?>" required><br>

         <label for="email">البريد الالكتروني لدي البائع</label>
         <input type="email" id="email" name="email" value="<?php echo $company['user_email']; ?>" required><br>

         <button type="submit">تعديل</button>
      </form>
   </div>
</div>

</body>
</html>
