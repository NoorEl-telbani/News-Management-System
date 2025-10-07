<?php
include "ConnectionOnDatabase.php";
$Sql = "SELECT news.*, categories.name AS category_name 
        FROM news 
        LEFT JOIN categories ON news.category_id = categories.id
        WHERE status='deleted'";
$Result = $Connection->query($Sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الأخبار المحذوفة - نظام إدارة الأخبار </title>
    <link rel="stylesheet" href="style.css">

   

</head>
<body>
    <h1>الأخبار المحذوفة</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>#</th>
            <th>العنوان</th>
            <th>الفئة</th>
            <th>تفاصيل</th>
            <th>صورة</th>
        </tr>
        <?php while($row = $Result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo $row["title"]; ?></td>
                <td><?php echo $row["category_name"]; ?></td>
                <td><?php echo $row["details"]; ?></td>
                <td>
                    <?php if($row["image"]): ?>
                        <img src="uploads/<?php echo $row["image"]; ?>" width="100">
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
    <p><a href="Dashboard.php">رجوع إلى القائمة الرئيسية</a></p>
</body>
</html>
