<?php
// logout.php
session_start();

// تدمير جميع بيانات الجلسة
$_SESSION = array();

// حذف كوكي الجلسة إذا كان موجوداً
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// تدمير الجلسة
session_destroy();

// حذف كوكيات تذكرني إذا كانت موجودة
if (isset($_COOKIE['user_email'])) {
    setcookie('user_email', '', time() - 3600, "/");
}
if (isset($_COOKIE['user_token'])) {
    setcookie('user_token', '', time() - 3600, "/");
}
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, "/");
}

// توجيه إلى صفحة تسجيل الدخول
header("Location: login.php");
exit();
?>