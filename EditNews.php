<?php
include "ConnectionOnDatabase.php";

if (!isset($_GET["id"])) {
    echo "No news selected!";
    exit();
}

$id = $_GET["id"];


$newsSql = "SELECT * FROM news WHERE id = $id";
$newsResult = $Connection->query($newsSql);

if ($newsResult->num_rows == 0) {
    echo "News not found!";
    exit();
}

$news = $newsResult->fetch_assoc();


$categories = $Connection->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل الخبر - نظام إدارة الأخبار </title>
    <link rel="stylesheet" href="style.css">

   

</head>
<body>
    <h1>تعديل الخبر</h1>
    <h2>بيانات الخبر </h2>

    <form action="EditNewsLogic.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $news['id']; ?>">

        <p  >  : عنوان الخبر</p>
        <input type="text" name="Title" value="<?php echo $news['title']; ?>" required><br>

        <p> : الفئة</p>
        <select name="CategoryId" required>
            <?php while($cat = $categories->fetch_assoc()): ?>
                <option value="<?php echo $cat['id']; ?>" 
                    <?php if($cat['id'] == $news['category_id']) echo "selected"; ?>>
                    <?php echo $cat['name']; ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <p > : تفاصيل الخبر</p>
        <textarea name="Details" rows="5" cols="30"><?php echo $news['details']; ?></textarea><br>

        <p > : الصورة الحالية</p>
        <?php if($news["image"]): ?>
            <img src="uploads/<?php echo $news['image']; ?>" width="120"><br>
        <?php else: ?>
            <p>لا توجد صورة</p>
        <?php endif; ?>

        <p  > : تغيير الصورة (اختياري)</p>
        <input type="file" name="Image"><br><br>

        <input type="submit" name="UpdateNews" value="حفظ التعديلات">
    </form>

    <p><a href="ViewNews.php">رجوع إلى الأخبار</a></p>
</body>
</html>
