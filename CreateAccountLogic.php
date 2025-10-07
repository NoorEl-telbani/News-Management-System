<?php 

include "ConnectionOnDatabase.php";

function validateData ($Data){
    $Data = trim($Data);
    $Data = htmlspecialchars($Data);
    return $Data ;
}

if ($Connection->error == false){
    if(isset ($_POST ["Create_Account"])){

        $Name = validateData($_POST["Name"]);
        $Email = validateData($_POST["Email"]);
        $Password = validateData($_POST["Password"]);
        $Confirm_Password = validateData($_POST["Confirm_Password"]);

        if ($Password === $Confirm_Password){
            $Password = password_hash($Password , PASSWORD_BCRYPT);
        } else {
            echo "كلمة المرور التي أدخلتها غير متطابقة! ";
            exit();
        }

        $Sql = "INSERT INTO Users ( Name , Email , Password ) 
        VALUES ('$Name' , '$Email' , '$Password' )";

        $Result = $Connection->query($Sql);

        if ($Result == true){
            header("Location: LogIn.php?statuesCode=201");
            exit();
        } else {
            echo "فشل في إنشاء حساب  ";
        }

    }
}

?>
