<?php
// 1. ابدأ الجلسة في كل صفحة


// // 2. أضف الاتصال بقاعدة البيانات
// require_once 'connect.php';

// // 3. أضف رأس الصفحة
include '../includes/header.php';

// // 4. أضف شريط التنقل
// include '../includes/navbar.php';

// // 5. محتوى الصفحة
// ?>

// <!-- محتوى HTML هنا -->

// <?php
// // 6. أضف تذييل الصفحة
// include 'includes/footer.php';
?>



<?php
session_start();
// include"connect.php";

// if(isset($_POST['login'])) {
//     $email = mysqli_real_escape_string($con, $_POST['email']);
//     $password = $_POST['password'];
    
//     $sql = "SELECT * FROM users WHERE email='$email'";
//     $result = mysqli_query($con, $sql);
//     $user = mysqli_fetch_assoc($result);
    
    if($user && password_verify($password, $user['password'])) {
        // حفظ بيانات الجلسة
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_type'] = $user['user_type'];
        
        // حفظ كوكي إذا اختار تذكرني
        if(isset($_POST['remember'])) {
            setcookie('user_email', $email, time() + (30 * 24 * 60 * 60));
        }
        
        header("Location: index.php");
        exit();
    } else {
        $error = "البريد أو كلمة المرور غير صحيحين";
    }

?>

<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <style>
        .login-box { width: 300px; margin: 100px auto; padding: 20px; border: 1px solid #ccc; }
        input { width: 100%; padding: 10px; margin: 5px 0; }
        button { width: 100%; padding: 10px; background: #4CAF50; color: white; border: none; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>تسجيل الدخول</h2>
    
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    
    <form method="POST">
        <input type="email" name="email" placeholder="البريد الإلكتروني" required><br>
        <input type="password" name="password" placeholder="كلمة المرور" required><br>
        <label><input type="checkbox" name="remember"> تذكرني</label><br><br>
        <button type="submit" name="login">تسجيل الدخول</button>
    </form>
    
    <p>ليس لديك حساب؟ <a href="register.php">سجل جديد</a></p>
    <p><a href="index.php">العودة للرئيسية</a></p>
</div>

</body>
</html>