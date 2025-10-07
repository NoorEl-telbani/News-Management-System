<?php
session_start();
include "ConnectionOnDatabase.php";

$UserId = $_SESSION["authUser"]["ID"];
$categories = $Connection->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة خبر جديد - نظام إدارة الأخبار </title>
    <link rel="stylesheet" href="style.css">

    

</head>
<body>
    <h1>إضافة خبر جديد </h1>
    <h2>بيانات الخبر </h2>
    <form action="AddNewsLogic.php" method="post" enctype="multipart/form-data">
        <p> :  عنوان الخبر  </p>
        <input type="text" name="Title" placeholder="أدخل عنوان الخبر" required><br>

        <p>  :  الفئة  </p>
        <select name="CategoryId" required>
            <option value="" >اختر الفئة</option>
            <?php while($cat = $categories->fetch_assoc()): ?>
                <option value="<?php echo $cat["id"]; ?>"><?php echo $cat["name"]; ?></option>
            <?php endwhile; ?>
        </select>
        <br>

        <p>  :  تفاصيل الخبر </p>
        <textarea name="Details" rows="5" cols="30" placeholder="أدخل تفاصيل الخبر "></textarea><br>

        <p>   :  صورة الخبر </p>
        <input type="file" name="Image"><br><br>

        <input type="hidden" name="UserId" value="<?php echo $UserId; ?>">
        <input type="submit" name="AddNews" value="إضافة الخبر +">
    </form>

    <p><a href="Dashboard.php">رجوع إلى القائمة الرئيسية</a></p>
</body>
</html>