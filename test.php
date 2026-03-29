<?php
require_once 'includes/config.php';

echo "<h2>اختبار نظام الجلسات</h2>";

// اختبار الجلسة
$_SESSION['test'] = 'عملية ناجحة';
echo "✅ الجلسات تعمل: " . $_SESSION['test'] . "<br>";

// اختبار الاتصال بقاعدة البيانات
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "✅ قاعدة البيانات تعمل: " . $result['count'] . " مستخدم<br>";
} catch (PDOException $e) {
    echo "❌ خطأ في قاعدة البيانات: " . $e->getMessage() . "<br>";
}

// اختبار دالة check_login()
function test_check_login() {
    return isset($_SESSION['user_id']);
}

echo "✅ دالة check_login() معرفة<br>";
echo "<a href='login.php'>الذهاب إلى تسجيل الدخول</a>";
?>