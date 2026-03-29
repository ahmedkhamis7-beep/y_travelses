<?php
// register.php
require_once './includes/config.php';
require_once './includes/auth.php';

$page_title = "إنشاء حساب جديد";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = register_user($_POST);
    
    if ($result['success']) {
        // show_message('success', $result['message']);
        redirect('login.php');
    } else {
        $error_message = $result['message'];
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
        /* استخدام نفس تنسيق index.php مع تعديلات بسيطة */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .register-container {
            width: 100%;
            max-width: 500px;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo h1 {
            color: #1e3c72;
            font-size: 2rem;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        .form-control:focus {
            border-color: #1e3c72;
            outline: none;
            box-shadow: 0 0 0 2px rgba(30, 60, 114, 0.2);
        }
        
        .btn {
            width: 100%;
            padding: 14px;
            background: #1e3c72;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }
        
        .btn:hover {
            background: #2a5298;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        
        .login-link a {
            color: #1e3c72;
            text-decoration: none;
            font-weight: bold;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="logo">
            <h1> إنشاء حساب جديد</h1>
            <!-- <p>انضم إلينا وابدأ رحلتك</p> -->
        </div>
        
        <?php if (isset($error_message)): ?>
            <div class="error-message">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="full_name">الاسم الكامل</label>
                <input type="text" 
                       id="full_name" 
                       name="full_name" 
                       class="form-control" 
                       required 
                       placeholder=" اسمك الكامل">
            </div>
            
            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       class="form-control" 
                       required 
                       placeholder="example@email.com">
            </div>
            
            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       class="form-control" 
                       required 
                       placeholder="6 أحرف على الأقل">
            </div>
            
            <div class="form-group">
                <label for="phone">رقم الهاتف (اختياري)</label>
                <input type="tel" 
                       id="phone" 
                       name="phone" 
                       class="form-control" 
                       placeholder="05xxxxxxxx">
            </div>
            
            <div class="form-group">
                <label for="birth_date">تاريخ الميلاد (اختياري)</label>
                <input type="date" 
                       id="birth_date" 
                       name="birth_date" 
                       class="form-control">
            </div>
            
            <button type="submit" class="btn">إنشاء حساب</button>
        </form>
        
        <div class="login-link">
            <p>لديك حساب بالفعل؟ <a href="login.php">سجل الدخول</a></p>
        </div>
    </div>
</body>
</html>