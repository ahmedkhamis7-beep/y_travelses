<?php
// search.php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = "البحث عن رحلات";

// جلب أنواع النقل للفلترة
$transport_types = get_transport_types();

// معالجة نموذج البحث
$from = $to = $date = $transport_type_id = '';
$trips = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['search'])) {
    $from = clean_input($_POST['from'] ?? $_GET['from'] ?? '');
    $to = clean_input($_POST['to'] ?? $_GET['to'] ?? '');
    $date = clean_input($_POST['date'] ?? $_GET['date'] ?? '');
    $transport_type_id = intval($_POST['transport_type_id'] ?? $_GET['transport_type_id'] ?? 0);
    
    // جلب الرحلات بناءً على معايير البحث
    try {
        $sql = "SELECT t.*, tt.name as transport_type, 
                (SELECT COUNT(*) FROM bookings WHERE trip_id = t.id) as booked_seats
                FROM trips t 
                JOIN transport_types tt ON t.transport_type_id = tt.id 
                WHERE t.status = 'active' AND t.available_seats > 0";
        
        $params = [];
        
        if (!empty($from)) {
            $sql .= " AND t.from_city LIKE ?";
            $params[] = "%$from%";
        }
        
        if (!empty($to)) {
            $sql .= " AND t.to_city LIKE ?";
            $params[] = "%$to%";
        }
        
        if (!empty($date)) {
            $sql .= " AND DATE(t.departure_time) = ?";
            $params[] = $date;
        }
        
        if ($transport_type_id > 0) {
            $sql .= " AND t.transport_type_id = ?";
            $params[] = $transport_type_id;
        }
        
        $sql .= " ORDER BY t.departure_time ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $trips = $stmt->fetchAll();
        
    } catch (PDOException $e) {
        log_error("خطأ في البحث عن الرحلات: " . $e->getMessage());
        $error = "حدث خطأ في البحث. يرجى المحاولة مرة أخرى.";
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
            gap: 15px;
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
        
        /* نموذج البحث */
        .search-form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin: 30px 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .form-title {
            color: #1e3c72;
            margin-bottom: 25px;
            text-align: center;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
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
        
        .search-btn {
            background: #4CAF50;
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            display: block;
            margin: 30px auto 0;
            width: 200px;
        }
        
        .search-btn:hover {
            background: #45a049;
        }
        
        /* نتائج البحث */
        .results-count {
            margin: 20px 0;
            color: #666;
            text-align: center;
        }
        
        .no-results {
            text-align: center;
            padding: 50px 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        
        .no-results i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 20px;
            display: block;
        }
        
        /* بطاقات الرحلات */
        .trips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        
        @media (max-width: 768px) {
            .trips-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .trip-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .trip-card:hover {
            transform: translateY(-5px);
        }
        
        .trip-header {
            background: #1e3c72;
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .trip-type {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .trip-route {
            font-size: 1.1rem;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        
        .trip-body {
            padding: 20px;
        }
        
        .trip-detail {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        
        .detail-label {
            color: #666;
        }
        
        .detail-value {
            color: #333;
            font-weight: 500;
        }
        
        .trip-price {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-top: 2px solid #eee;
        }
        
        .price-amount {
            font-size: 2rem;
            color: #4CAF50;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .book-btn {
            background: #4CAF50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }
        
        .book-btn:hover {
            background: #45a049;
        }
        
        .seats-info {
            color: #666;
            font-size: 0.9rem;
            margin-top: 5px;
        }
        
        .seats-available {
            color: #4CAF50;
            font-weight: bold;
        }
        
        .seats-low {
            color: #ff9800;
            font-weight: bold;
        }
        
        .seats-full {
            color: #dc3545;
            font-weight: bold;
        }
        
        /* تذييل الصفحة */
        footer {
            background: #1e3c72;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 50px;
        }
        
        /* رسائل النظام */
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- رأس الصفحة -->
    <header>
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">🚀 نظام حجز تذاكر السفر</a>
                <nav class="nav-links">
                    <a href="index.php"><i class="fas fa-home"></i> الرئيسية</a>
                    <?php if (isLoggedIn()): ?>
                        <a href="user/bookings.php"><i class="fas fa-calendar-check"></i> حجوزاتي</a>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
                    <?php else: ?>
                        <a href="login.php"><i class="fas fa-sign-in-alt"></i> تسجيل الدخول</a>
                        <a href="register.php"><i class="fas fa-user-plus"></i> إنشاء حساب</a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- عرض الرسائل -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="<?php echo $_SESSION['message']['type'] == 'success' ? 'success-message' : 'error-message'; ?>">
                <?php echo $_SESSION['message']['text']; ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="error-message">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <!-- نموذج البحث -->
        <div class="search-form">
            <h2 class="form-title"><i class="fas fa-search"></i> ابحث عن رحلة</h2>
            
            <form method="GET" action="">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="from"><i class="fas fa-map-marker-alt"></i> من</label>
                        <input type="text" 
                               id="from" 
                               name="from" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($from); ?>"
                               placeholder="مدينة المغادرة">
                    </div>
                    
                    <div class="form-group">
                        <label for="to"><i class="fas fa-map-marker"></i> إلى</label>
                        <input type="text" 
                               id="to" 
                               name="to" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($to); ?>"
                               placeholder="مدينة الوصول">
                    </div>
                    
                    <div class="form-group">
                        <label for="date"><i class="fas fa-calendar-alt"></i> تاريخ المغادرة</label>
                        <input type="date" 
                               id="date" 
                               name="date" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($date); ?>"
                               min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="transport_type_id"><i class="fas fa-bus"></i> نوع الرحلة</label>
                        <select name="transport_type_id" id="transport_type_id" class="form-control">
                            <option value="">كل الأنواع</option>
                            <?php foreach ($transport_types as $type): ?>
                                <option value="<?php echo $type['id']; ?>"
                                    <?php if ($transport_type_id == $type['id']) echo 'selected'; ?>>
                                    <?php echo $type['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <button type="submit" name="search" class="search-btn">
                    <i class="fas fa-search"></i> بحث
                </button>
            </form>
        </div>
        
        <!-- نتائج البحث -->
        <?php if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])): ?>
            <div class="results-count">
                <h3>تم العثور على <?php echo count($trips); ?> رحلة</h3>
            </div>
            
            <?php if (empty($trips)): ?>
                <div class="no-results">
                    <i class="fas fa-plane-slash"></i>
                    <h3>لم يتم العثور على رحلات</h3>
                    <p>حاول تعديل معايير البحث أو ابحث عن رحلة في تاريخ آخر</p>
                </div>
            <?php else: ?>
                <div class="trips-grid">
                    <?php foreach ($trips as $trip): 
                        // حساب المقاعد المتبقية
                        $available_seats = $trip['available_seats'] - ($trip['booked_seats'] ?? 0);
                        $seats_class = 'seats-available';
                        
                        if ($available_seats <= 0) {
                            $seats_class = 'seats-full';
                            $available_seats = 0;
                        } elseif ($available_seats <= 5) {
                            $seats_class = 'seats-low';
                        }
                    ?>
                    <div class="trip-card">
                        <div class="trip-header">
                            <div class="trip-type"><?php echo $trip['transport_type']; ?></div>
                            <div class="trip-route">
                                <span><?php echo $trip['from_city']; ?></span>
                                <i class="fas fa-long-arrow-alt-right"></i>
                                <span><?php echo $trip['to_city']; ?></span>
                            </div>
                        </div>
                        
                        <div class="trip-body">
                            <div class="trip-detail">
                                <span class="detail-label">تاريخ المغادرة:</span>
                                <span class="detail-value">
                                    <?php echo date('Y-m-d', strtotime($trip['departure_time'])); ?>
                                </span>
                            </div>
                            
                            <div class="trip-detail">
                                <span class="detail-label">وقت المغادرة:</span>
                                <span class="detail-value">
                                    <?php echo date('H:i', strtotime($trip['departure_time'])); ?>
                                </span>
                            </div>
                            
                            <div class="trip-detail">
                                <span class="detail-label">وقت الوصول:</span>
                                <span class="detail-value">
                                    <?php echo date('H:i', strtotime($trip['arrival_time'])); ?>
                                </span>
                            </div>
                            
                            <div class="trip-detail">
                                <span class="detail-label">المدة:</span>
                                <span class="detail-value">
                                    <?php
                                    $departure = new DateTime($trip['departure_time']);
                                    $arrival = new DateTime($trip['arrival_time']);
                                    $interval = $departure->diff($arrival);
                                    echo $interval->format('%h ساعة %i دقيقة');
                                    ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="trip-price">
                            <div class="price-amount"><?php echo $trip['price']; ?> ريال</div>
                            <div class="seats-info">
                                المقاعد المتاحة: 
                                <span class="<?php echo $seats_class; ?>">
                                    <?php echo $available_seats; ?> مقعد
                                </span>
                            </div>
                            
                            <?php if ($available_seats > 0): ?>
                                <?php if (isLoggedIn()): ?>
                                    <a href="book.php?trip_id=<?php echo $trip['id']; ?>" class="book-btn">
                                        <i class="fas fa-ticket-alt"></i> حجز الآن
                                    </a>
                                <?php else: ?>
                                    <a href="login.php?redirect=book.php?trip_id=<?php echo $trip['id']; ?>" class="book-btn">
                                        <i class="fas fa-sign-in-alt"></i> سجل الدخول للحجز
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <button class="book-btn" style="background: #6c757d;" disabled>
                                    <i class="fas fa-times"></i> لا توجد مقاعد
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <!-- إذا لم يكن هناك بحث، عرض بعض الرحلات المقترحة -->
        <?php if (!isset($_GET['search'])): ?>
            <?php
            // جلب بعض الرحلات المقترحة
            try {
                $stmt = $pdo->query("SELECT t.*, tt.name as transport_type 
                                    FROM trips t 
                                    JOIN transport_types tt ON t.transport_type_id = tt.id 
                                    WHERE t.status = 'active' AND t.available_seats > 0 
                                    ORDER BY t.departure_time ASC 
                                    LIMIT 6");
                $suggested_trips = $stmt->fetchAll();
            } catch (PDOException $e) {
                $suggested_trips = [];
            }
            ?>
            
            <?php if (!empty($suggested_trips)): ?>
                <div style="margin-top: 50px;">
                    <h2 style="color: #1e3c72; text-align: center; margin-bottom: 30px;">
                        <i class="fas fa-star"></i> رحلات مقترحة
                    </h2>
                    
                    <div class="trips-grid">
                        <?php foreach ($suggested_trips as $trip): ?>
                        <div class="trip-card">
                            <div class="trip-header">
                                <div class="trip-type"><?php echo $trip['transport_type']; ?></div>
                                <div class="trip-route">
                                    <span><?php echo $trip['from_city']; ?></span>
                                    <i class="fas fa-long-arrow-alt-right"></i>
                                    <span><?php echo $trip['to_city']; ?></span>
                                </div>
                            </div>
                            
                            <div class="trip-body">
                                <div class="trip-detail">
                                    <span class="detail-label">تاريخ المغادرة:</span>
                                    <span class="detail-value">
                                        <?php echo date('Y-m-d H:i', strtotime($trip['departure_time'])); ?>
                                    </span>
                                </div>
                                
                                <div class="trip-detail">
                                    <span class="detail-label">المقاعد المتاحة:</span>
                                    <span class="detail-value"><?php echo $trip['available_seats']; ?></span>
                                </div>
                            </div>
                            
                            <div class="trip-price">
                                <div class="price-amount"><?php echo $trip['price']; ?> ريال</div>
                                
                                <?php if (isLoggedIn()): ?>
                                    <a href="book.php?trip_id=<?php echo $trip['id']; ?>" class="book-btn">
                                        <i class="fas fa-ticket-alt"></i> حجز الآن
                                    </a>
                                <?php else: ?>
                                    <a href="login.php?redirect=book.php?trip_id=<?php echo $trip['id']; ?>" class="book-btn">
                                        <i class="fas fa-sign-in-alt"></i> سجل الدخول للحجز
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    
    <!-- تذييل الصفحة -->
    <footer>
        <div class="container">
            <p>© <?php echo date('Y'); ?> نظام حجز تذاكر السفر. جميع الحقوق محفوظة.</p>
            <p>📞 للاستفسارات: 1234-5678 | ✉️ info@travelsystem.com</p>
        </div>
    </footer>
    
    <script>
        // تعيين التاريخ الحالي كحد أدنى لتاريخ السفر
        document.getElementById('date').min = new Date().toISOString().split('T')[0];
        
        // إضافة اقتراحات للمدن
        const cities = [
            'صنعاء', 'عدن', 'تعز', 'الحديدة', 'المكلا', 'سيئون', 
            'إب', 'ذمار', 'حجة', 'مأرب', 'عمران', 'البيضاء',
            'الرياض', 'جدة', 'دبي', 'أبوظبي', 'الدوحة', 'مسقط'
        ];
        
        // تأخير التحميل لحفظ الأداء
        setTimeout(() => {
            // إنشاء قوائم اقتراحات للمدن
            const fromInput = document.getElementById('from');
            const toInput = document.getElementById('to');
            
            function createDatalist(inputId, cities) {
                const datalist = document.createElement('datalist');
                datalist.id = inputId + '-list';
                
                cities.forEach(city => {
                    const option = document.createElement('option');
                    option.value = city;
                    datalist.appendChild(option);
                });
                
                document.body.appendChild(datalist);
                return datalist.id;
            }
            
            const fromListId = createDatalist('from', cities);
            const toListId = createDatalist('to', cities);
            
            fromInput.setAttribute('list', fromListId);
            toInput.setAttribute('list', toListId);
        }, 1000);
    </script>
</body>
</html>