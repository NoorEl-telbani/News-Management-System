<?php include "ConnectionOnDatabase.php"; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة فئة - نظام إدارة الأخبار </title>
    <link rel="stylesheet" href="style.css">

   

</head>
<body>
    <h1>إضافة فئة جديدة </h1>
    <h2>بيانات الفئة </h2>
    <form action="AddCategoryLogic.php" method="post">
        <p>: اسم الفئة </p>
        <input type="text" name="CategoryName" placeholder="مثل : أخبار سياسية " required >
        <input type="submit" name="AddCategory" value="إضافة فئة +">
    </form>
    <p><a href="Dashboard.php">رجوع إلى القائمة الرئيسية</a></p>
</body>
</html>
