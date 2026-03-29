<?php
// book.php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// التحقق من تسجيل الدخول
if (!isLoggedIn()) {
    show_message('error', 'يجب تسجيل الدخول أولاً');
    redirect('login.php');
}

$page_title = "حجز تذكرة سفر";

// التحقق من وجود معرف الرحلة
if (!isset($_GET['trip_id']) || empty($_GET['trip_id'])) {
    show_message('error', 'لم يتم تحديد رحلة');
    redirect('index.php');
}

$trip_id = intval($_GET['trip_id']);

// جلب بيانات الرحلة
try {
    $stmt = $pdo->prepare("SELECT t.*, tt.name as transport_type 
                          FROM trips t 
                          JOIN transport_types tt ON t.transport_type_id = tt.id 
                          WHERE t.id = ? AND t.status = 'active'");
    $stmt->execute([$trip_id]);
    $trip = $stmt->fetch();
    
    if (!$trip) {
        show_message('error', 'الرحلة غير موجودة أو غير متاحة');
        redirect('index.php');
    }
} catch (PDOException $e) {
    log_error("خطأ في جلب بيانات الرحلة: " . $e->getMessage());
    show_message('error', 'حدث خطأ في جلب بيانات الرحلة');
    redirect('index.php');
}

// معالجة نموذج الحجز
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $passenger_count = intval($_POST['passenger_count']);
    $notes = clean_input($_POST['notes'] ?? '');
    
    // التحقق من صحة البيانات
    if ($passenger_count < 1 || $passenger_count > 10) {
        $error = "عدد المسافرين يجب أن يكون بين 1 و 10";
    } elseif ($passenger_count > $trip['available_seats']) {
        $error = "لا توجد مقاعد كافية. المقاعد المتاحة: " . $trip['available_seats'];
    } else {
        // حساب السعر الإجمالي
        $total_price = $trip['price'] * $passenger_count;
        
        try {
            // بدء معاملة
            $pdo->beginTransaction();
            
            // إضافة الحجز
            $stmt = $pdo->prepare("INSERT INTO bookings 
                                  (user_id, trip_id, passenger_count, total_price, notes) 
                                  VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $_SESSION['user_id'],
                $trip_id,
                $passenger_count,
                $total_price,
                $notes
            ]);
            
            $booking_id = $pdo->lastInsertId();
            
            // تحديث عدد المقاعد المتاحة
            $stmt = $pdo->prepare("UPDATE trips 
                                  SET available_seats = available_seats - ? 
                                  WHERE id = ? AND available_seats >= ?");
            $stmt->execute([$passenger_count, $trip_id, $passenger_count]);
            
            // تأكيد المعاملة
            $pdo->commit();
            
            show_message('success', "تم الحجز بنجاح! رقم الحجز: #$booking_id");
            redirect('user/bookings.php');
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            log_error("خطأ في الحجز: " . $e->getMessage());
            $error = "حدث خطأ أثناء عملية الحجز. يرجى المحاولة مرة أخرى.";
        }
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
            max-width: 1000px;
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
        
        .booking-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 30px;
        }
        
        @media (max-width: 768px) {
            .booking-container {
                grid-template-columns: 1fr;
            }
        }
        
        .trip-details {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .booking-form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        
        .detail-label {
            font-weight: bold;
            color: #1e3c72;
        }
        
        .detail-value {
            color: #333;
        }
        
        .price-display {
            text-align: center;
            margin: 25px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 2px solid #1e3c72;
        }
        
        .price-amount {
            font-size: 2.5rem;
            color: #4CAF50;
            font-weight: bold;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #1e3c72;
        }
        
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
        }
        
        select.form-control {
            cursor: pointer;
        }
        
        .btn {
            background: #4CAF50;
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
            margin-top: 10px;
        }
        
        .btn:hover {
            background: #45a049;
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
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
                <a href="index.php" class="logo">مرحبا بك في ارض اليمن</a>
                <nav class="nav-links">
                    <a href="index.php">الرئيسية</a>
                    <a href="user/bookings.php">حجوزاتي</a>
                    <a href="logout.php">تسجيل الخروج</a>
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
        
        <h1 style="text-align: center; margin: 30px 0; color: #1e3c72;">هل انت متاكد للحجز</h1>
        
        <div class="booking-container">
            <!-- تفاصيل الرحلة -->
            <div class="trip-details">
                <h2 style="color: #1e3c72; margin-bottom: 25px; text-align: center;">تفاصيل الرحلة</h2>
                
                <div class="detail-row">
                    <span class="detail-label">نوع الرحلة:</span>
                    <span class="detail-value"><?php echo $trip['transport_type']; ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">من:</span>
                    <span class="detail-value"><?php echo $trip['from_city']; ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">إلى:</span>
                    <span class="detail-value"><?php echo $trip['to_city']; ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">تاريخ المغادرة:</span>
                    <span class="detail-value"><?php echo date('Y-m-d H:i', strtotime($trip['departure_time'])); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">تاريخ الوصول:</span>
                    <span class="detail-value"><?php echo date('Y-m-d H:i', strtotime($trip['arrival_time'])); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">المقاعد المتاحة:</span>
                    <span class="detail-value"><?php echo $trip['available_seats']; ?> مقعد</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">السعر للفرد:</span>
                    <span class="detail-value" style="color: #4CAF50; font-weight: bold;">
                        <?php echo $trip['price']; ?> ريال
                    </span>
                </div>
                
                <div class="price-display">
                    <p style="margin-bottom: 10px;">السعر الإجمالي:</p>
                    <p class="price-amount" id="total-price"><?php echo $trip['price']; ?> ريال</p>
                    <p style="color: #666; font-size: 0.9rem;">(للشخص الواحد)</p>
                </div>
            </div>
            
            <!-- نموذج الحجز -->
            <div class="booking-form">
                <h2 style="color: #1e3c72; margin-bottom: 25px; text-align: center;">معلومات الحجز</h2>
                
                <form method="POST" action="" id="booking-form">
                    <div class="form-group">
                        <label for="passenger_count">عدد المسافرين</label>
                        <select name="passenger_count" id="passenger_count" class="form-control" required>
                            <option value="">اختر عدد المسافرين</option>
                            <?php for ($i = 1; $i <= min(10, $trip['available_seats']); $i++): ?>
                                <option value="<?php echo $i; ?>"><?php echo $i; ?> مسافر</option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">ملاحظات إضافية (اختياري)</label>
                        <textarea name="notes" id="notes" class="form-control" rows="4" 
                                  placeholder="أي ملاحظات خاصة بالحجز..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="passenger_name">اسم المسافر الرئيسي</label>
                        <input type="text" id="passenger_name" class="form-control" 
                               value="<?php echo $_SESSION['user_name']; ?>" disabled>
                        <small style="color: #666;">(سيتم استخدام اسم حسابك)</small>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn">تأكيد الحجز والدفع</button>
                        <a href="index.php" class="btn btn-secondary" style="text-align: center; display: block; margin-top: 10px;">
                            إلغاء والعودة
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- تذييل الصفحة -->
    <footer>
        <div class="container">
            <p>© 2025م نظام حجز تذاكر السفر. جميع الحقوق محفوظة.</p>
        </div>
    </footer>
    
    <script>
        // تحديث السعر الإجمالي عند تغيير عدد المسافرين
        document.getElementById('passenger_count').addEventListener('change', function() {
            const passengerCount = this.value;
            const pricePerPerson = <?php echo $trip['price']; ?>;
            const totalPrice = passengerCount * pricePerPerson;
            
            document.getElementById('total-price').textContent = totalPrice + ' ريال';
        });
        
        // تأكيد قبل إرسال النموذج
        document.getElementById('booking-form').addEventListener('submit', function(e) {
            if (!confirm('هل أنت متأكد من تأكيد الحجز؟')) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>