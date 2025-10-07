<?php
include "ConnectionOnDatabase.php";

if (isset($_POST["AddNews"])) {
    $Title = $_POST["Title"];
    $CategoryId = $_POST["CategoryId"];
    $Details = $_POST["Details"];
    $UserId = $_POST["UserId"];

    
    $ImageName = "";
    if (!empty($_FILES["Image"]["name"])) {
        $ImageName = time() . "_" . $_FILES["Image"]["name"];
        move_uploaded_file($_FILES["Image"]["tmp_name"], "uploads/" . $ImageName);
    }

    $Sql = "INSERT INTO news (title, category_id, details, image, user_id, status)
            VALUES ('$Title', '$CategoryId', '$Details', '$ImageName', '$UserId', 'active')";
    $Result = $Connection->query($Sql);

    if ($Result) {
        header("Location: ViewNews.php");
        exit();
    } else {
        echo "حدث خطأ أثناء إضافة الخبر ";
    }
}
?>
