<?php
include "ConnectionOnDatabase.php";

if (!isset($_GET['id'])) {
    echo "لم يتم اختيار أي فئة!";
    exit();
}

$id = $_GET['id'];

$Sql = "SELECT * FROM categories WHERE id = $id";
$Result = $Connection->query($Sql);

if ($Result->num_rows == 0) {
    echo "الفئة غير موجودة!";
    exit();
}

$Category = $Result->fetch_assoc();

if (isset($_POST['UpdateCategory'])) {
    $Name = trim($_POST['CategoryName']);
    $SqlUpdate = "UPDATE categories SET name='$Name' WHERE id=$id";
    if ($Connection->query($SqlUpdate)) {
        header("Location: ViewCategories.php");
        exit();
    } else {
        echo "حدث خطأ أثناء تعديل الفئة.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل الفئة - نظام إدارة الأخبار</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>تعديل الفئة</h1>
    <form action="" method="post">
        <p>اسم الفئة:</p>
        <input type="text" name="CategoryName" value="<?php echo htmlspecialchars($Category['name']); ?>" required>
        <br><br>
        <input type="submit" name="UpdateCategory" value="حفظ التعديلات">
    </form>
    <p><a href="ViewCategories.php">رجوع إلى عرض الفئات</a></p>
</body>
</html>
