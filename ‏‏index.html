<?php
// index.php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = "نظام حجز تذاكر السفر - الرئيسية";

// جلب الرحلات المميزة
try {
    $stmt = $pdo->query("SELECT t.*, tt.name as transport_type 
                        FROM trips t 
                        JOIN transport_types tt ON t.transport_type_id = tt.id 
                        WHERE t.status = 'active' AND t.available_seats > 0 
                        ORDER BY t.departure_time ASC 
                        LIMIT 4");
    $featured_trips = $stmt->fetchAll();
} catch (PDOException $e) {
    log_error("خطأ في جلب الرحلات المميزة: " . $e->getMessage());
    $featured_trips = [];
}

// جلب عدد المستخدمين والحجوزات (للإحصائيات)
try {
    // عدد المستخدمين
    $stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users");
    $total_users = $stmt->fetch()['total_users'];
    
    // عدد الحجوزات اليوم
    $stmt = $pdo->query("SELECT COUNT(*) as today_bookings FROM bookings WHERE DATE(booking_date) = CURDATE()");
    $today_bookings = $stmt->fetch()['today_bookings'];
    
    // عدد الرحلات النشطة
    $stmt = $pdo->query("SELECT COUNT(*) as active_trips FROM trips WHERE status = 'active'");
    $active_trips = $stmt->fetch()['active_trips'];
    
} catch (PDOException $e) {
    $total_users = $today_bookings = $active_trips = 0;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
        }
        
        /* الشريط العلوي */
        .top-bar {
            background: rgba(0, 0, 0, 0.2);
            padding: 15px 0;
            backdrop-filter: blur(10px);
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .top-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo i {
            font-size: 2.5rem;
            color: #00f5ff;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .logo h1 {
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .logo span {
            color: #00f5ff;
        }
        
        .nav-links {
            display: flex;
            gap: 25px;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 30px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }
        
        .login-btn {
            background: linear-gradient(45deg, #00f5ff, #00b7ff);
            font-weight: bold;
        }
        
        .login-btn:hover {
            background: linear-gradient(45deg, #00b7ff, #00f5ff);
        }
        
        /* الهيرو سيكشن */
        .hero {
            padding: 100px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .plane-animation {
            position: absolute;
            top: 50px;
            right: -100px;
            font-size: 10rem;
            color: rgba(255, 255, 255, 0.1);
            animation: fly 15s linear infinite;
        }
        
        @keyframes fly {
            0% { 
                transform: translateX(0) translateY(0) rotate(0deg);
                opacity: 0.1;
            }
            50% { 
                transform: translateX(-50vw) translateY(20px) rotate(5deg);
                opacity: 0.2;
            }
            100% { 
                transform: translateX(-100vw) translateY(0) rotate(0deg);
                opacity: 0.1;
            }
        }
        
        .hero-content h2 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        
        .hero-content p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto 40px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.9);
        }
        
        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 40px;
        }
        
        .btn {
            padding: 18px 40px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-primary {
            background: linear-gradient(45deg, #00f5ff, #00b7ff);
            color: white;
            box-shadow: 0 5px 20px rgba(0, 245, 255, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 245, 255, 0.4);
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }
        
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
        }
        
        /* الإحصائيات */
        .stats-section {
            background: rgba(0, 0, 0, 0.2);
            padding: 60px 0;
            margin: 50px 0;
            backdrop-filter: blur(10px);
            border-radius: 20px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .stat-card {
            text-align: center;
            padding: 30px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            transition: all 0.3s;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(0, 245, 255, 0.3);
        }
        
        .stat-icon {
            font-size: 3rem;
            color: #00f5ff;
            margin-bottom: 20px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
            color: white;
        }
        
        .stat-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
        }
        
        /* الرحلات المميزة */
        .featured-section {
            padding: 80px 0;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 30px;
            margin-bottom: 50px;
        }
        
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 50px;
            color: white;
        }
        
        .trips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .trip-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .trip-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            border-color: rgba(0, 245, 255, 0.3);
        }
        
        .trip-header {
            background: linear-gradient(45deg, #00f5ff, #00b7ff);
            padding: 25px;
            text-align: center;
        }
        
        .trip-type {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .trip-route {
            font-size: 1.1rem;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
        }
        
        .trip-body {
            padding: 25px;
        }
        
        .trip-detail {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .trip-price {
            text-align: center;
            padding: 25px;
            background: rgba(0, 0, 0, 0.2);
        }
        
        .price-amount {
            font-size: 2rem;
            font-weight: bold;
            color: #00f5ff;
            margin-bottom: 15px;
        }
        
        /* لماذا تختارنا */
        .features-section {
            padding: 80px 0;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .feature-card {
            text-align: center;
            padding: 40px 30px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            transition: all 0.3s;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(0, 245, 255, 0.3);
        }
        
        .feature-icon {
            font-size: 3rem;
            color: #00f5ff;
            margin-bottom: 25px;
        }
        
        .feature-title {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: white;
        }
        
        .feature-desc {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
        }
        
        /* الفوتر */
        footer {
            background: rgba(0, 0, 0, 0.3);
            padding: 60px 0 30px;
            margin-top: 100px;
            backdrop-filter: blur(10px);
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-column h3 {
            font-size: 1.5rem;
            margin-bottom: 25px;
            color: #00f5ff;
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 12px;
        }
        
        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .footer-links a:hover {
            color: #00f5ff;
            padding-right: 10px;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            font-size: 1.2rem;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background: #00f5ff;
            transform: translateY(-3px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
        }
        
        /* التجاوب */
        @media (max-width: 768px) {
            .top-content {
                flex-direction: column;
                gap: 20px;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .hero-content h2 {
                font-size: 2.5rem;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
            
            .plane-animation {
                font-size: 6rem;
            }
        }
        
        /* رسائل النظام */
        .message {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.95);
            color: #333;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            z-index: 1000;
            animation: slideIn 0.3s ease;
            max-width: 400px;
        }
        
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        .message.success {
            border-right: 5px solid #4CAF50;
        }
        
        .message.error {
            border-right: 5px solid #f44336;
        }
    </style>
</head>
<body>
    <!-- شريط التنقل العلوي -->
    <div class="top-bar">
        <div class="container">
            <div class="top-content">
                <div class="logo">
                    <i class="fas fa-plane-departure"></i>
                    <h1>سفر<span>نا</span></h1>
                </div>
                
                <nav class="nav-links">
                    <a href="#home"><i class="fas fa-home"></i> الرئيسية</a>
                    <a href="search.php"><i class="fas fa-search"></i> البحث عن رحلات</a>
                    <?php if (isLoggedIn()): ?>
                        <a href="user/bookings.php"><i class="fas fa-calendar-check"></i> حجوزاتي</a>
                        <?php if (isAdmin()): ?>
                            <a href="admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> لوحة التحكم</a>
                        <?php endif; ?>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
                    <?php else: ?>
                        <a href="login.php" class="login-btn"><i class="fas fa-sign-in-alt"></i> تسجيل الدخول</a>
                        <a href="register.php"><i class="fas fa-user-plus"></i> إنشاء حساب</a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </div>

    <!-- القسم الرئيسي -->
    <section class="hero" id="home">
        <div class="plane-animation">
            <i class="fas fa-plane"></i>
        </div>
        
        <div class="container">
            <div class="hero-content">
                <h2>سافر بسهولة، استمتع براحة البال</h2>
                <p>نوفر لك تجربة حجز سفر مريحة وآمنة. اختر وجهتك، وحدد رحلتك، واترك الباقي علينا</p>
                
                <div class="cta-buttons">
                    <a href="search.php" class="btn btn-primary">
                        <i class="fas fa-search"></i> ابحث عن رحلة
                    </a>
                    <?php if (!isLoggedIn()): ?>
                        <a href="register.php" class="btn btn-secondary">
                            <i class="fas fa-user-plus"></i> انضم إلينا الآن
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- الإحصائيات -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-number"><?php echo number_format($total_users); ?>+</div>
                    <div class="stat-label">مستخدم سعيد</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-plane"></i></div>
                    <div class="stat-number"><?php echo $active_trips; ?></div>
                    <div class="stat-label">رحلة نشطة</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-ticket-alt"></i></div>
                    <div class="stat-number"><?php echo $today_bookings; ?></div>
                    <div class="stat-label">حجز اليوم</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-city"></i></div>
                    <div class="stat-number">15+</div>
                    <div class="stat-label">وجهة حول العالم</div>
                </div>
            </div>
        </div>
    </section>

    <!-- الرحلات المميزة -->
    <section class="featured-section">
        <div class="container">
            <h2 class="section-title">رحلات مميزة</h2>
            
            <?php if (empty($featured_trips)): ?>
                <div style="text-align: center; padding: 50px; color: rgba(255,255,255,0.7);">
                    <i class="fas fa-plane-slash" style="font-size: 4rem; margin-bottom: 20px;"></i>
                    <h3 style="margin-bottom: 15px;">لا توجد رحلات متاحة حالياً</h3>
                    <p>سنضيف رحلات جديدة قريباً!</p>
                </div>
            <?php else: ?>
                <div class="trips-grid">
                    <?php foreach ($featured_trips as $trip): ?>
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
                                <span>تاريخ المغادرة:</span>
                                <span><?php echo date('Y-m-d', strtotime($trip['departure_time'])); ?></span>
                            </div>
                            
                            <div class="trip-detail">
                                <span>وقت المغادرة:</span>
                                <span><?php echo date('H:i', strtotime($trip['departure_time'])); ?></span>
                            </div>
                            
                            <div class="trip-detail">
                                <span>المقاعد المتاحة:</span>
                                <span style="color: #00f5ff;"><?php echo $trip['available_seats']; ?></span>
                            </div>
                        </div>
                        
                        <div class="trip-price">
                            <div class="price-amount"><?php echo $trip['price']; ?> ريال</div>
                            <?php if (isLoggedIn()): ?>
                                <a href="book.php?trip_id=<?php echo $trip['id']; ?>" class="btn btn-primary" style="padding: 10px 25px;">
                                    <i class="fas fa-ticket-alt"></i> احجز الآن
                                </a>
                            <?php else: ?>
                                <a href="login.php?redirect=book.php?trip_id=<?php echo $trip['id']; ?>" class="btn btn-primary" style="padding: 10px 25px;">
                                    <i class="fas fa-sign-in-alt"></i> سجل الدخول للحجز
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div style="text-align: center; margin-top: 50px;">
                    <a href="search.php" class="btn btn-secondary" style="padding: 15px 40px;">
                        <i class="fas fa-eye"></i> عرض جميع الرحلات
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- لماذا تختارنا -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">لماذا تختار سفرنا؟</h2>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3 class="feature-title">حجز آمن</h3>
                    <p class="feature-desc">نضمن حماية بياناتك وخصوصيتك مع أنظمة دفع آمنة ومشفرة</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                    <h3 class="feature-title">حجز سريع</h3>
                    <p class="feature-desc">أنجز حجزك في أقل من 3 دقائق بواجهة مستخدم بسيطة وسهلة</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-headset"></i></div>
                    <h3 class="feature-title">دعم فني 24/7</h3>
                    <p class="feature-desc">فريق دعم فني متاح على مدار الساعة لمساعدتك في أي وقت</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-percentage"></i></div>
                    <h3 class="feature-title">أسعار تنافسية</h3>
                    <p class="feature-desc">أفضل الأسعار في السوق مع عروض وخصومات حصرية</p>
                </div>
            </div>
        </div>
    </section>

    <!-- الفوتر -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>عن سفرنا</h3>
                    <p style="color: rgba(255,255,255,0.8); line-height: 1.6; margin-bottom: 20px;">
                        نقدم لكم أفضل خدمة حجز تذاكر سفر بأعلى معايير الجودة والراحة. 
                        نسعى لجعل تجربة سفركم لا تنسى.
                    </p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h3>روابط سريعة</h3>
                    <ul class="footer-links">
                        <li><a href="#home">الرئيسية</a></li>
                        <li><a href="search.php">البحث عن رحلات</a></li>
                        <li><a href="about.php">من نحن</a></li>
                        <li><a href="contact.php">اتصل بنا</a></li>
                        <li><a href="privacy.php">سياسة الخصوصية</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>خدماتنا</h3>
                    <ul class="footer-links">
                        <li><a href="#">حجز طيران</a></li>
                        <li><a href="#">حجز باصات</a></li>
                        <li><a href="#">حجز قطارات</a></li>
                        <li><a href="#">رحلات سياحية</a></li>
                        <li><a href="#">تأمين سفر</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>معلومات الاتصال</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt" style="margin-left: 8px;"></i> صنعاء، اليمن</li>
                        <li><i class="fas fa-phone" style="margin-left: 8px;"></i> 1234-5678</li>
                        <li><i class="fas fa-envelope" style="margin-left: 8px;"></i> info@safarna.com</li>
                        <li><i class="fas fa-clock" style="margin-left: 8px;"></i> 24/7 متاحون</li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>© <?php echo date('Y'); ?> جميع الحقوق محفوظة - نظام سفرنا لحجز تذاكر السفر</p>
            </div>
        </div>
    </footer>

    <!-- عرض رسائل النظام -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="message <?php echo $_SESSION['message']['type']; ?>">
            <?php echo $_SESSION['message']['text']; ?>
        </div>
        <?php 
        // حذف الرسالة بعد عرضها
        unset($_SESSION['message']); 
        // إخفاء الرسالة بعد 5 ثواني
        echo '<script>
            setTimeout(function() {
                document.querySelector(".message").style.display = "none";
            }, 5000);
        </script>';
        ?>
    <?php endif; ?>

    <script>
        // تأثير التمرير السلس للروابط
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // تأثير ظهور العناصر عند التمرير
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // تطبيق التأثير على البطاقات
        document.querySelectorAll('.stat-card, .trip-card, .feature-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });

        // تحديث الوقت الحي في الشريط العلوي
        function updateTime() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            };
            
            const timeElement = document.getElementById('current-time');
            if (timeElement) {
                timeElement.textContent = now.toLocaleDateString('ar-SA', options);
            }
        }

        // إضافة الوقت إلى الشريط العلوي
        const timeElement = document.createElement('div');
        timeElement.id = 'current-time';
        timeElement.style.color = 'rgba(255,255,255,0.7)';
        timeElement.style.fontSize = '0.9rem';
        timeElement.style.marginTop = '10px';
        document.querySelector('.top-content').appendChild(timeElement);
        
        updateTime();
        setInterval(updateTime, 1000);
    </script>
</body>
</html>