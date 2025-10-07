<?php
include "ConnectionOnDatabase.php";

if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $Connection->query("UPDATE news SET status='deleted' WHERE id=$id");
}

$Sql = "SELECT news.*, categories.name AS category_name 
        FROM news 
        LEFT JOIN categories ON news.category_id = categories.id
        WHERE status='active'";
$Result = $Connection->query($Sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جميع الأخبار - نظام إدارة الأخبار</title>
    <link rel="stylesheet" href="style.css">


</head>
<body>
    <h1>جميع الأخبار</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>#</th>
            <th>العنوان</th>
            <th>الفئة</th>
            <th>تفاصيل الخبر </th>
            <th>الصورة</th>
            <th>الإجراءات</th>
        </tr>
        <?php while($row = $Result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo $row["title"]; ?></td>
                <td><?php echo $row["category_name"]; ?></td>
                <td><?php echo $row["details"]; ?></td>
                <td>
                    <img src="uploads/<?php echo $row['image']; ?>" width="100">


                </td>
                <td>
                    <a href="EditNews.php?id=<?php echo $row["id"]; ?>">تعديل</a>
                    <a href="ViewNews.php?delete=<?php echo $row["id"]; ?>">حذف</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
    <p><a href="Dashboard.php">رجوع إلى القائمة الرئيسية</a></p>
</body>
</html>
