<?php
// admin/index.php
require_once '../includes/config.php';
require_once 'bookings.php';
require_once 'dashboard.php';

// التحقق من أن المستخدم مدير
if (!isAdmin()) {
    show_message('error', 'ليس لديك صلاحية للدخول إلى لوحة التحكم');
    redirect('../index.php');
}

// توجيه إلى لوحة التحكم الرئيسية
redirect('dashboard.php');
?>