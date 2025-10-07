<!DOCTYPE html>
<html lang="ar" dir="rtl" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - نظام إدارة الأخبار </title>
    <link rel="stylesheet" href="style.css">


</head>
<body>
    <h1>نظام إدارة الأخبار </h1>
    <h2>تسجيل الدخول </h2>
    <?php 
    if (isset($_GET["statuesCode"])){
        if ($_GET["statuesCode"]=="201")
            echo "Account Created" ;
    }
    ?>

    <form action="LogInLogic.php" method="post">
        <p> : البريد الإلكتروني  </p>
        <input type="Email" name="Email" placeholder="أدخل البريد الإلكتروني"></br>

        <p>: كلمة المرور  </p>
        <input type="Password" name="Password" placeholder="******** "></br>

         <input type="submit" name="LogIn" value="تسجيل الدخول " >
    </form>
    <p>ليس لديك حساب ؟<a href="CreateAccount.php"> أنشئ حساباً جديداً </a></p>
</body>
</html>
