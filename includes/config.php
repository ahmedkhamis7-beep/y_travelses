<?php
// session_start();
define('DB_NAME', 'travel_booking_system');
// config.php

// إعدادات قاعدة البيانات
define('DB_HOST', 'localhost');
// define('DB_NAME', 'travel_booking_system');
define('DB_USER', 'root');
define('DB_PASS', '');

// إعدادات الموقع
define('SITE_URL', 'http://localhost/travel-system/');
define('SITE_NAME', 'نظام حجز تذاكر السفر');

// الاتصال بقاعدة البيانات باستخدام PDO
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage());
}

// دوال مساعدة
function redirect($url) {
    header("Location: " . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>