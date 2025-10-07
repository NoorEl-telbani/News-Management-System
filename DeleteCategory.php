<?php
include "ConnectionOnDatabase.php";

if (!isset($_GET['id'])) {
    echo "لم يتم اختيار أي فئة!";
    exit();
}

$id = $_GET['id'];

// حذف الفئة
$SqlDelete = "DELETE FROM categories WHERE id = $id";

if ($Connection->query($SqlDelete)) {
    header("Location: ViewCategories.php");
    exit();
} else {
    echo "حدث خطأ أثناء حذف الفئة.";
}
?>
