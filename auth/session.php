

<?php
// // 1. ابدأ الجلسة في كل صفحة
// session_start();

// // 2. أضف الاتصال بقاعدة البيانات
// require_once 'connect.php';

// // 3. أضف رأس الصفحة
// include 'includes/header.php';

// // 4. أضف شريط التنقل
// include 'includes/navbar.php';

// // 5. محتوى 
// session_start();

// إذا كان هناك كوكي تذكرني
if(isset($_COOKIE['remember_token']) && !isset($_SESSION['user_id'])) {
    $token = $_COOKIE['remember_token'];
    // التحقق من التوكن في قاعدة البيانات
    $query = "SELECT * FROM users WHERE remember_token = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if($user = mysqli_fetch_assoc($result)) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_type'] = $user['user_type'];
    }
}

// حماية الصفحات
function requireLogin() {
    if(!isset($_SESSION['user_id'])) {
        redirect('../auth/login.php');
    }
}

function requireAdmin() {
    requireLogin();
    if($_SESSION['user_type'] != 'admin') {
        redirect('../index.php');
    }
}
?>