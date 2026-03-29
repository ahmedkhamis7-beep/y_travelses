<?php

session_start(); 
// require_once '../includes/config.php';
// include 'users.php';

// إعادة تفعيل التحقق من المدير
// if (!isAdmin()) {
//     show_message('error', 'ليس لديك صلاحية للدخول إلى لوحة التحكم');
//     redirect('../index.php');
// }
// ... بقية الكود

// admin/dashboard.php
require_once '../includes/config.php';

// التحقق من أن المستخدم مدير
// if (!isAdmin()) {
//     show_message('error', 'ليس لديك صلاحية للدخول إلى لوحة التحكم');
//     redirect('../index.php');
// }

$page_title = "لوحة تحكم المدير";

// إحصائيات النظام
try {
    // عدد المستخدمين
    $stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users");
    $total_users = $stmt->fetch()['total_users'];
    
    // عدد الرحلات النشطة
    $stmt = $pdo->query("SELECT COUNT(*) as active_trips FROM trips WHERE status = 'active'");
    $active_trips = $stmt->fetch()['active_trips'];
    
    // عدد الحجوزات هذا الشهر
    $stmt = $pdo->query("SELECT COUNT(*) as monthly_bookings FROM bookings 
                         WHERE MONTH(booking_date) = MONTH(CURRENT_DATE()) 
                         AND YEAR(booking_date) = YEAR(CURRENT_DATE())");
    $monthly_bookings = $stmt->fetch()['monthly_bookings'];
    
    // إجمالي الإيرادات هذا الشهر
    $stmt = $pdo->query("SELECT SUM(total_price) as monthly_revenue FROM bookings 
                         WHERE payment_status = 'paid' 
                         AND MONTH(booking_date) = MONTH(CURRENT_DATE()) 
                         AND YEAR(booking_date) = YEAR(CURRENT_DATE())");
    $monthly_revenue = $stmt->fetch()['monthly_revenue'] ?: 0;
    
    // آخر الحجوزات
    $stmt = $pdo->query("SELECT b.*, u.full_name, t.from_city, t.to_city 
                         FROM bookings b
                         JOIN users u ON b.user_id = u.id
                         JOIN trips t ON b.trip_id = t.id
                         ORDER BY b.booking_date DESC LIMIT 5");
    $recent_bookings = $stmt->fetchAll();
    
} catch (PDOException $e) {
    log_error("خطأ في جلب إحصائيات النظام: " . $e->getMessage());
    $total_users = $active_trips = $monthly_bookings = $monthly_revenue = 0;
    $recent_bookings = [];
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="../css.css" class="">
</head>
<body>
    <!-- شريط التنقل الجانبي -->
    <nav class="sidebar">
        <div class="logo">
            <h2> لوحة التحكم</h2>
            <small style="color: #aaa;">إدارة النظام</small>
        </div>
        
        <ul class="nav-menu">
            <li><a href="dashboard.php" class="active"><i>🏠</i> الرئيسية</a></li>
            <li><a href="users.php"><i>👥</i> إدارة المستخدمين</a></li>
            <li><a href="trips.php"><i>✈️</i> إدارة الرحلات</a></li>
            <li><a href="bookings.php"><i>🎫</i> إدارة الحجوزات</a></li>
            <li><a href="reports.php"><i>📊</i> التقارير</a></li>
            <li><a href="settings.php"><i>⚙️</i> الإعدادات</a></li>
            <li><a href="../index.php"><i>🌐</i> زيارة الموقع</a></li>
            <li><a href="../logout.php"><i>🚪</i> تسجيل الخروج</a></li>
        </ul>
    </nav>
    
    <!-- المحتوى الرئيسي -->
    <div class="main-content">
        <!-- رأس الصفحة -->
        <div class="header">
            <h1>لوحة تحكم المدير</h1>
            <div class="user-info">
                <span>مرحباً،</span>
                <a href="../logout.php" class="logout-btn">تسجيل الخروج</a>
            </div>
        </div>
        
        <!-- عرض الرسائل -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="message <?php echo $_SESSION['message']['type']; ?>">
                <?php echo $_SESSION['message']['text']; ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        
        <!-- بطاقات الإحصائيات -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-number"><?php echo $total_users; ?></div>
                <div class="stat-label">إجمالي المستخدمين</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">✈️</div>
                <div class="stat-number"><?php echo $active_trips; ?></div>
                <div class="stat-label">رحلات نشطة</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">🎫</div>
                <div class="stat-number"><?php echo $monthly_bookings; ?></div>
                <div class="stat-label">حجوزات هذا الشهر</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div class="stat-number revenue"><?php echo number_format($monthly_revenue, 2); ?> ريال</div>
                <div class="stat-label">إيرادات هذا الشهر</div>
            </div>
        </div>
        
        <!-- الحجوزات الأخيرة -->
        <div class="recent-section">
            <h2 class="section-title">آخر الحجوزات</h2>
            
            <?php if (empty($recent_bookings)): ?>
                <p style="text-align: center; color: #666; padding: 30px;">لا توجد حجوزات حديثة</p>
            <?php else: ?>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>رقم الحجز</th>
                                <th>المسافر</th>
                                <th>المسار</th>
                                <th>التاريخ</th>
                                <th>المبلغ</th>
                                <th>حالة الحجز</th>
                                <th>حالة الدفع</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_bookings as $booking): ?>
                            <tr>
                                <td>#<?php echo $booking['id']; ?></td>
                                <td><?php echo $booking['full_name']; ?></td>
                                <td><?php echo $booking['from_city']; ?> → <?php echo $booking['to_city']; ?></td>
                                <td><?php echo date('Y-m-d', strtotime($booking['booking_date'])); ?></td>
                                <td><?php echo $booking['total_price']; ?> ريال</td>
                                <td>
                                    <span class="status-badge status-<?php echo $booking['booking_status']; ?>">
                                        <?php 
                                        $status_text = [
                                            'pending' => 'معلق',
                                            'confirmed' => 'مؤكد',
                                            'cancelled' => 'ملغي'
                                        ];
                                        echo $status_text[$booking['booking_status']];
                                        ?>
                                    </span>
                                </td>
                                <td class="payment-<?php echo $booking['payment_status']; ?>">
                                    <?php 
                                    $payment_text = [
                                        'pending' => 'قيد الانتظار',
                                        'paid' => 'مدفوع',
                                        'failed' => 'فشل الدفع'
                                    ];
                                    echo $payment_text[$booking['payment_status']];
                                    ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="bookings.php" style="color: #1e3c72; text-decoration: none; font-weight: bold;">
                        عرض جميع الحجوزات →
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- روابط سريعة -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 40px;">
            <a href="trips.php?action=add" style="background: #4CAF50; color: white; padding: 15px; border-radius: 8px; text-decoration: none; text-align: center;">
                ➕ إضافة رحلة جديدة
            </a>
            <a href="users.php" style="background: #2196F3; color: white; padding: 15px; border-radius: 8px; text-decoration: none; text-align: center;">
                👥 إدارة المستخدمين
            </a>
            <a href="reports.php" style="background: #FF9800; color: white; padding: 15px; border-radius: 8px; text-decoration: none; text-align: center;">
                📊 عرض التقارير
            </a>
        </div>
    </div>
</body>
</html>