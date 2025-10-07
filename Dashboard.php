<?php
session_start();
$Name = $_SESSION["authUser"]["Name"];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الصفحة الرئيسية - نظام إدارة الاخبار </title>
    <link rel="stylesheet" href="style.css">

    

</head>
<body>
    <h1>مرحبا,  <?php echo ($Name); ?></h1>
    <ul>
        <li><a href="AddCategory.php">إضافة فئة</a></li>
        <li><a href="ViewCategories.php">عرض الفئات</a></li>
        <li><a href="AddNews.php">إضافة خبر</a></li>
        <li><a href="ViewNews.php">عرض جميع الأخبار</a></li>
        <li><a href="DeletedNews.php">عرض الأخبار المحذوفة</a></li>
    </ul>
</body>
</html>
