<?php
include "ConnectionOnDatabase.php";

if (isset($_POST["UpdateNews"])) {
    $id = $_POST["id"];
    $Title = $_POST["Title"];
    $CategoryId = $_POST["CategoryId"];
    $Details = $_POST["Details"];

  
    $ImageName = "";
    if (!empty($_FILES["Image"]["name"])) {
        $ImageName = time() . "_" . $_FILES["Image"]["name"];
        move_uploaded_file($_FILES["Image"]["tmp_name"], "uploads/" . $ImageName);

        
        $Sql = "UPDATE news 
                SET title='$Title', category_id='$CategoryId', details='$Details', image='$ImageName'
                WHERE id=$id";
    } else {
      
        $Sql = "UPDATE news 
                SET title='$Title', category_id='$CategoryId', details='$Details'
                WHERE id=$id";
    }

    $Result = $Connection->query($Sql);

    if ($Result) {
        header("Location: ViewNews.php");
        exit();
    } else {
        echo "Error" ;
    }
}
?>
