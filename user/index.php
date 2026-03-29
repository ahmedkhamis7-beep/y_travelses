<?php
// user/index.php
require_once '../includes/config.php';

// التحقق من تسجيل الدخول
if (!isLoggedIn()) {
    redirect('../login.php');
}

// توجيه المستخدم إلى صفحة الحجوزات
redirect('bookings.php');
?>