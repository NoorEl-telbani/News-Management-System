<?php 
session_start();

include "ConnectionOnDatabase.php"; 
if ($Connection->error == false ){
    if (isset ($_POST["LogIn"])){
        $Email = $_POST["Email"];
        $Password = $_POST["Password"];

        $Sql = "SELECT * from Users WHERE Email = '$Email' ";

        $Result = $Connection->query($Sql);

        if($Result->num_rows > 0 ){
            $Data = $Result->fetch_assoc();
            if (password_verify($Password , $Data["Password"])){
                $_SESSION["authUser"] = $Data ;
                header("Location: Dashboard.php");
                exit();
            } else {
                echo "كلمة المرور خاطئة";
            }
        } else {
            echo "فشل في تسجيل الدخول - البريد الالكتروني غير موجود ";
        }
    }
}
?>
