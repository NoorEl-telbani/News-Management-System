<?php
include "ConnectionOnDatabase.php";
$Sql = "SELECT * FROM categories";
$Result = $Connection->query($Sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عرض الفئات - نظام إدارة الأخبار </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>جميع الفئات</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>#</th>
            <th>اسم الفئة</th>
            <th>الإجراءات</th>
        </tr>
        <?php while($row = $Result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo $row["name"]; ?></td>
                <td>
                    <a href="EditCategory.php?id=<?php echo $row['id']; ?>">تعديل</a> |
                    <a href="DeleteCategory.php?id=<?php echo $row['id']; ?>" onclick="return confirm('هل أنت متأكد من حذف هذه الفئة؟');">حذف</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
    <p><a href="Dashboard.php">رجوع إلى القائمة الرئيسية</a></p>
</body>
</html>
