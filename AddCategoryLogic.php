<?php
include "ConnectionOnDatabase.php";

if (isset($_POST["AddCategory"])) {
    $CategoryName = trim($_POST["CategoryName"]);

    $Sql = "INSERT INTO categories (name) VALUES ('$CategoryName')";
    $Result = $Connection->query($Sql);

    if ($Result) {
        header("Location: ViewCategories.php");
        exit();
    } else {
        echo "حدث خطأ أثناء إضافة فئة" ;
    }
}
?>
