<?php
// user/bookings.php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// التحقق من تسجيل الدخول
if (!isLoggedIn()) {
    redirect('../login.php');
}

$page_title = "حجوزاتي";

// جلب حجوزات المستخدم
try {
    $stmt = $pdo->prepare("SELECT b.*, t.from_city, t.to_city, t.departure_time, 
                          t.price as trip_price, tt.name as transport_type
                          FROM bookings b
                          JOIN trips t ON b.trip_id = t.id
                          JOIN transport_types tt ON t.transport_type_id = tt.id
                          WHERE b.user_id = ?
                          ORDER BY b.booking_date DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $bookings = $stmt->fetchAll();
} catch (PDOException $e) {
    log_error("خطأ في جلب الحجوزات: " . $e->getMessage());
    $bookings = [];
}

// معالجة إلغاء الحجز
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking'])) {
    $booking_id = intval($_POST['booking_id']);
    
    try {
        // التحقق من ملكية الحجز
        $stmt = $pdo->prepare("SELECT b.*, t.departure_time 
                              FROM bookings b
                              JOIN trips t ON b.trip_id = t.id
                              WHERE b.id = ? AND b.user_id = ?");
        $stmt->execute([$booking_id, $_SESSION['user_id']]);
        $booking = $stmt->fetch();
        
        if ($booking) {
            // التحقق من الوقت (لا يمكن إلغاء قبل 24 ساعة من المغادرة)
            $departure_time = new DateTime($booking['departure_time']);
            $current_time = new DateTime();
            $hours_diff = ($departure_time->getTimestamp() - $current_time->getTimestamp()) / 3600;
            
            if ($hours_diff < 24) {
                $error = "لا يمكن إلغاء الحجز قبل أقل من 24 ساعة من موعد المغادرة";
            } elseif ($booking['booking_status'] === 'cancelled') {
                $error = "هذا الحسب ملغي بالفعل";
            } else {
                // تحديث حالة الحجز
                $stmt = $pdo->prepare("UPDATE bookings 
                                      SET booking_status = 'cancelled' 
                                      WHERE id = ?");
                $stmt->execute([$booking_id]);
                
                // إعادة المقاعد المتاحة
                $stmt = $pdo->prepare("UPDATE trips 
                                      SET available_seats = available_seats + ? 
                                      WHERE id = ?");
                $stmt->execute([$booking['passenger_count'], $booking['trip_id']]);
                
                show_message('success', "تم إلغاء الحجز بنجاح");
                redirect('bookings.php');
            }
        } else {
            $error = "الحجز غير موجود أو ليس لديك صلاحية للإلغاء";
        }
    } catch (PDOException $e) {
        log_error("خطأ في إلغاء الحجز: " . $e->getMessage());
        $error = "حدث خطأ أثناء الإلغاء";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }
        
        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 4px;
            transition: background 0.3s;
        }
        
        .nav-links a:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .user-welcome {
            text-align: center;
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin: 30px 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .bookings-section {
            margin-top: 40px;
        }
        
        .section-title {
            color: #1e3c72;
            margin-bottom: 30px;
            font-size: 1.8rem;
            text-align: center;
        }
        
        .bookings-table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-collapse: collapse;
        }
        
        .bookings-table th {
            background: #1e3c72;
            color: white;
            padding: 15px;
            text-align: right;
            font-weight: bold;
        }
        
        .bookings-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .bookings-table tr:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
        }
        
        .status-confirmed {
            background: #d4edda;
            color: #155724;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9rem;
            transition: background 0.3s;
        }
        
        .btn-cancel {
            background: #dc3545;
            color: white;
        }
        
        .btn-cancel:hover {
            background: #c82333;
        }
        
        .btn-details {
            background: #17a2b8;
            color: white;
        }
        
        .btn-details:hover {
            background: #138496;
        }
        
        .btn-disabled {
            background: #6c757d;
            color: white;
            cursor: not-allowed;
        }
        
        .no-bookings {
            text-align: center;
            padding: 50px;
            background: white;
            border-radius: 10px;
            color: #666;
        }
        
        .no-bookings a {
            color: #1e3c72;
            text-decoration: none;
            font-weight: bold;
        }
        
        .no-bookings a:hover {
            text-decoration: underline;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        
        footer {
            background: #1e3c72;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <!-- رأس الصفحة -->
    <header>
        <div class="container">
            <div class="header-content">
                <a href="../index.php" class="logo"> اهلا </a>
                <nav class="nav-links">
                    <span>مرحباً، <?php echo $_SESSION['user_name']; ?></span>
                    <a href="../index.php">الرئيسية</a>
                    <a href="profile.php">حسابي</a>
                    <a href="../logout.php">تسجيل الخروج</a>
                </nav>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- عرض الرسائل -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="message <?php echo $_SESSION['message']['type']; ?>">
                <?php echo $_SESSION['message']['text']; ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="error-message">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <!-- ترحيب -->
        <div class="user-welcome">
            <h1 style="color: #1e3c72; margin-bottom: 15px;">مرحباً بك، <?php echo $_SESSION['user_name']; ?></h1>
            <p style="color: #666; font-size: 1.1rem;">إدارة حجوزاتك وتذاكر سفرك</p>
            <a href="../index.php" class="btn" style="background: #4CAF50; color: white; padding: 10px 25px; margin-top: 15px; display: inline-block;">
                احجز رحلة جديدة
            </a>
        </div>
        
        <!-- قائمة الحجوزات -->
        <div class="bookings-section">
            <h2 class="section-title">حجوزاتي</h2>
            
            <?php if (empty($bookings)): ?>
                <div class="no-bookings">
                    <p style="font-size: 1.2rem; margin-bottom: 20px;">لا توجد حجوزات لديك حتى الآن</p>
                    <a href="../index.php">↶ ابحث عن رحلة واحجز الآن</a>
                </div>
            <?php else: ?>
                <div style="overflow-x: auto;">
                    <table class="bookings-table">
                        <thead>
                            <tr>
                                <th>رقم الحجز</th>
                                <th>نوع الرحلة</th>
                                <th>المسار</th>
                                <th>تاريخ المغادرة</th>
                                <th>عدد المسافرين</th>
                                <th>السعر الإجمالي</th>
                                <th>حالة الحجز</th>
                                <th>حالة الدفع</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td>#<?php echo $booking['id']; ?></td>
                                <td><?php echo $booking['transport_type']; ?></td>
                                <td><?php echo $booking['from_city']; ?> → <?php echo $booking['to_city']; ?></td>
                                <td><?php echo date('Y-m-d H:i', strtotime($booking['departure_time'])); ?></td>
                                <td><?php echo $booking['passenger_count']; ?></td>
                                <td style="color: #4CAF50; font-weight: bold;">
                                    <?php echo $booking['total_price']; ?> ريال
                                </td>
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
                                <td>
                                    <?php 
                                    $payment_text = [
                                        'pending' => 'قيد الانتظار',
                                        'paid' => 'مدفوع',
                                        'failed' => 'فشل الدفع'
                                    ];
                                    echo $payment_text[$booking['payment_status']];
                                    ?>
                                </td>
                                <td>
                                    <?php if ($booking['booking_status'] === 'confirmed'): ?>
                                        <form method="POST" action="" style="display: inline;">
                                            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                            <button type="submit" name="cancel_booking" class="btn btn-cancel"
                                                    onclick="return confirm('هل أنت متأكد من إلغاء هذا الحجز؟')">
                                                إلغاء
                                            </button>
                                        </form>
                                    <?php elseif ($booking['booking_status'] === 'pending'): ?>
                                        <button class="btn btn-disabled">بانتظار التأكيد</button>
                                    <?php else: ?>
                                        <button class="btn btn-disabled">ملغي</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div style="margin-top: 30px; text-align: center; color: #666;">
                    <p>إجمالي عدد الحجوزات: <strong><?php echo count($bookings); ?></strong></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- تذييل الصفحة -->
    <footer>
        <div class="container">
            <p>© 2025 نظام حجز تذاكر السفر. جميع الحقوق محفوظة.</p>
            <p>للاستفسارات: احمد خميس@tr_system.com</p>
        </div>
    </footer>
</body>
</html>