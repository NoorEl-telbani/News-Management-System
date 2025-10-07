<!DOCTYPE html>
<html lang="ar" dir="rtl" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - نظام إدارة الأخبار </title>
    <link rel="stylesheet" href="style.css">

    

</head>
<body>
    <h1>نظام إدارة الأخبار </h1>
    <h2>إنشاء حساب جديد </h2>
    <form action="CreateAccountLogic.php" method="post">
        <p>: الاسم  </p>
        <input type="text" name="Name" placeholder="أدخل الاسم  "></br>

        <p>: البريد الإلكتروني  </p>
        <input type="Email" name="Email" placeholder="أدخل البريد الإلكتروني "></br>

        <p>  : كلمة المرور   </p>
        <input type="Password" name="Password" placeholder="******** "></br>

        <p>  : تأكيد كلمة المرور  </p>
        <input type="Password" name="Confirm_Password" placeholder="******** "></br>

        <input type="submit" name="Create_Account" value="إنشاء حساب  " >

    </form>
    <p>لديك حساب بالفعل؟ <a href="LogIn.php">سجل دخولك </a></p>
</body>
</html>
