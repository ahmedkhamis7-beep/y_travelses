<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'نظام حجز تذاكر السفر'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/style.css">
    <style>
        :root {
            --primary-color: #1e3c72;
            --secondary-color: #2a5298;
            --success-color: #4CAF50;
            --danger-color: #dc3545;
            --warning-color: #ff9800;
            --info-color: #2196F3;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        /* رأس الصفحة */
        .main-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        
        .logo-icon {
            font-size: 2rem;
        }
        
        .logo-text {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
        }
        
        .logo-subtext {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.8);
            margin-top: 2px;
        }
        
        /* التنقل */
        .main-nav {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .nav-link {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 4px;
            transition: background 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .btn {
            background: var(--success-color);
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.3s;
            font-weight: 500;
        }
        
        .btn:hover {
            background: #45a049;
        }
        
        .btn-outline {
            background: transparent;
            border: 1px solid white;
        }
        
        .btn-outline:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .user-welcome {
            color: rgba(255,255,255,0.9);
            margin-left: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        /* المحتوى الرئيسي */
        .main-content {
            flex: 1;
            padding: 30px 0;
        }
        
        /* رسائل النظام */
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        /* تذييل الصفحة */
        .main-footer {
            background: var(--dark-color);
            color: white;
            padding: 40px 0 20px;
            margin-top: auto;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .footer-section h3 {
            color: white;
            margin-bottom: 20px;
            font-size: 1.3rem;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-section h3:after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            width: 50px;
            height: 2px;
            background: var(--success-color);
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: #adb5bd;
            text-decoration: none;
            transition: color 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .footer-links a:hover {
            color: white;
            padding-right: 5px;
        }
        
        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #adb5bd;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .social-icon:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #adb5bd;
            font-size: 0.9rem;
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .main-nav {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .nav-link {
                padding: 6px 12px;
                font-size: 0.9rem;
            }
            
            .user-welcome {
                margin-left: 0;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- رأس الصفحة -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <a href="<?php echo SITE_URL; ?>index.php" class="logo">
                    <span class="logo-icon">🚀</span>
                    <div>
                        <div class="logo-text">سفري</div>
                        <div class="logo-subtext">نظام حجز تذاكر السفر</div>
                    </div>
                </a>
                
                <nav class="main-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span class="user-welcome">
                            <i class="fas fa-user"></i>
                            مرحباً، <?php echo $_SESSION['user_name']; ?>
                        </span>
                        
                        <?php if ($_SESSION['user_type'] === 'admin'): ?>
                            <a href="<?php echo SITE_URL; ?>admin/dashboard.php" class="nav-link">
                                <i class="fas fa-tachometer-alt"></i>
                                لوحة التحكم
                            </a>
                        <?php else: ?>
                            <a href="<?php echo SITE_URL; ?>user/profile.php" class="nav-link">
                                <i class="fas fa-user-circle"></i>
                                حسابي
                            </a>
                            <a href="<?php echo SITE_URL; ?>user/bookings.php" class="nav-link">
                                <i class="fas fa-calendar-check"></i>
                                حجوزاتي
                            </a>
                        <?php endif; ?>
                        
                        <a href="<?php echo SITE_URL; ?>logout.php" class="nav-link btn-outline">
                            <i class="fas fa-sign-out-alt"></i>
                            تسجيل الخروج
                        </a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>login.php" class="nav-link">
                            <i class="fas fa-sign-in-alt"></i>
                            تسجيل الدخول
                        </a>
                        <a href="<?php echo SITE_URL; ?>register.php" class="btn">
                            <i class="fas fa-user-plus"></i>
                            إنشاء حساب
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <!-- عرض الرسائل -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="container">
            <div class="alert alert-<?php echo $_SESSION['message']['type']; ?>">
                <?php echo $_SESSION['message']['text']; ?>
            </div>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <!-- المحتوى الرئيسي -->
    <main class="main-content">