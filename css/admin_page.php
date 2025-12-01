<?php
@include 'config.php';
session_start();

// تحقق من صلاحيات المستخدم
if (!isset($_SESSION['admin_name'])) {
    header('location:login.php');
    exit();
}

// استعلام لجلب بيانات الشركات
$sql = "SELECT * FROM company";
$result = mysqli_query($conn, $sql);

// استعلام لجلب بيانات المشترين
$sql_buyers = "SELECT * FROM buyer";
$result_buyers = mysqli_query($conn, $sql_buyers);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <link rel="stylesheet" href="css/stylee.css">
    <style>
      body {
         font-family: Arial, sans-serif;
         margin: 20px;
         padding: 0;
         overflow-x: auto; /* تمكين التمرير الأفقي للصفحة بأكملها */
      }

      .container {
         min-width: 1200px; /* تعديل هذه القيمة بناءً على عرض الجدول */
      }

      .table-container {
         width: 100%; /* التأكد من عدم وجود تمرير أفقي داخل الجدول */
         margin-left:25%;
      }

      table {
         width: 100%;
         border-collapse: collapse;
         margin-top: 20px;
         table-layout: fixed;
      }

      table, th, td {
         border: 1px solid black;
      }

      th, td {
         padding: 12px;
         text-align: left;
         word-wrap: break-word;
         white-space: normal;
      }

      th {
         background-color: #f2f2f2;
         font-size: 14px;
      }

      td {
         font-size: 13px;
      }

      .btn {
         background-color: #4CAF50;
         color: white;
         padding: 10px 15px;
         text-decoration: none;
         border-radius: 5px;
         margin-top: 20px !important;
         display: inline-block;
      }

      .btn:hover {
         background-color: #45a049;
      }

      .delete-btn {
         background-color: #f44336; /* اللون الأحمر لزر الحذف */
         color: white;
         padding: 5px 10px;
         text-decoration: none;
         border-radius: 5px;
         white-space: nowrap;
      }

      .update-btn {
         background-color: green; /* اللون الأخضر لزر التعديل */
         color: white;
         padding: 5px 10px;
         text-decoration: none;
         border-radius: 5px;
         white-space: nowrap;
      }

      .action-buttons {
         display: flex;
         justify-content: flex-start;
      }

      .delete-btn, .update-btn {
         margin-right: 10px;
      }

      .delete-btn:hover {
         background-color: #e53935;
      }

      /* تخصيص عرض العمود "Project_Overview" */
      th:nth-child(3), td:nth-child(3) {
          width: 250px; /* تحديد عرض العمود */
          word-wrap: break-word; /* التأكد من التفاف النص داخل الخلايا */
      }

      /* تصميم متجاوب */
      @media (max-width: 768px) {
         table {
            width: auto; /* تعيين عرض الجدول إلى تلقائي على الهواتف المحمولة */
            border-collapse: collapse;
            margin: 0;
         }

         table, th, td {
            font-size: 12px;
         }

         th, td {
            padding: 8px;
         }

         .container {
            padding: 10px;
         }

         .content {
            margin: 0;
            padding: 15px;
         }

         h1, h2 {
            font-size: 18px;
            margin-left: 1200px;
         }

         .btn {
            padding: 8px 12px;
         }

         .table-container {
            overflow-x: auto;
            margin-left: 1000px;
         }

         th, td {
            max-width: 200px;
            word-wrap: break-word;
         }
      }

      @media (min-width: 1024px) {
         table {
            width: auto;
         }

         th {
            width: 150px;
            max-width: 300px;
         }
      }

      /* تنسيق عرض الصور في الجدول */
      img {
         max-width: 150px;
         max-height: 150px;
         object-fit: cover;
      }
   </style>
</head>
<body>

<div class="container">
    <div class="content">
        <h1>مرحبًا، <span><?php echo $_SESSION['admin_name']; ?></span></h1>

  
      
        <!-- قسم بيانات الشركات -->
        <div id="companies" class="tab-content active">
            <h2>بيانات الشركات</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>اسم المشروع</th>
                            <th>وصف موجز للمشروع</th>
                            <th>تصنيف المشروع</th>
                            <th>حالة المشروع</th>
                            <th>عنوان المشروع</th>
                            <th>الموقع الالكتروني</th>
                            <th>سعر البيع المطلوب</th>
                            <th>متوسط الإيرادات الشهرية</th>
                            <th>متوسط المصروفات الشهرية</th>
                            <th>صافي الأرباح الشهرية</th>
                            <th>تفاصيل إضافية</th>
                            <th>سبب البيع</th>
                            <th>اسم البائع</th>
                            <th>رقم البائع</th>
                            <th>البريد الإلكتروني</th>
                            <th>الصور</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                              <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['Project_Overview']; ?></td>
                        <td><?php echo $row['Type']; ?></td>
                        <td><?php echo $row['Status']; ?></td>
                        <td><?php echo $row['Location']; ?></td>
                        <td><?php echo $row['Financial_Information']; ?></td>
                        <td><?php echo $row['Selling_Price']; ?></td>
                        <td><?php echo $row['Monthly_Revenue']; ?></td>
                        <td><?php echo $row['Monthly_Expenses']; ?></td>
                        <td><?php echo $row['Monthly_Profit']; ?></td>
                        <td><?php echo $row['Additional_Details']; ?></td>
                        <td><?php echo $row['Reason_for_Sale']; ?></td>
                        <td><?php echo $row['user_name']; ?></td>
                        <td><?php echo $row['user_phone']; ?></td>
                        <td><?php echo $row['user_email']; ?></td>
                        <td>
                            <?php
                            // تحويل السلسلة المفصولة بفواصل إلى مصفوفة من الصور
                            $images = explode(',', $row['project_image']);
                            foreach ($images as $image) {
                                echo '<img src="' . $image . '" alt="Project Image">';
                            }
                            ?>
                        </td>
                        <td class="action-buttons">
                            <a href="delete_company.php?id=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('هل أنت متأكد أنك تريد حذف هذه الشركة؟');">مسح</a>
                            <a href="update_company.php?id=<?php echo $row['id']; ?>" class="update-btn">تعديل</a>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='18'>لا توجد بيانات لعرضها</td></tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- قسم بيانات المشترين -->
        <div id="buyers" class="tab-content">
            <h2>بيانات المشترين</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>اسم المشتري</th>
                            <th>البريد الإلكتروني</th>
                            <th>رقم الهاتف</th>
                            <th>تفاصيل إضافية</th>
                            <th>الدوله </th>
                            <th>المدينه </th>
                            <th>نوع المشاريع التي تهتم بها</th>
                            <th>الميزانيه  </th>
                            <th>هل تفضل مشاريع قائمة أم جديدة </th>
                            <th>متطلبات اضافيه </th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result_buyers) > 0) {
                            while ($row = mysqli_fetch_assoc($result_buyers)) {
                                echo "<tr>";
                                echo "<td>" . $row['id'] . "</td>";
                                echo "<td>" . $row['user_name'] . "</td>";
                                echo "<td>" . $row['user_email'] . "</td>";
                                echo "<td>" . $row['user_phone'] . "</td>";
                                echo "<td>" . $row['details'] . "</td>";
                                echo "<td>" . $row['country'] . "</td>";
                                echo "<td>" . $row['city'] . "</td>";
                                echo "<td>" . $row['project_type'] . "</td>";
                                echo "<td>" . $row['budget'] . "</td>";
                                echo "<td>" . $row['project_preference'] . "</td>";
                                echo "<td>" . $row['additional_requirements'] . "</td>";
                                echo "<td><a href='delete_buyer.php?id=" . $row['id'] . "' class='delete-btn' onclick='return confirm(\"هل أنت متأكد أنك تريد حذف هذا المشتري؟\");'>مسح</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>لا توجد بيانات لعرضها</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <a href="logout.php" class="btn">تسجيل الخروج</a>
    </div>
</div>



</body>
</html>
