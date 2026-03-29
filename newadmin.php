<?php
// add_new_admin.php - إضافة مدير جديد مباشرة
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة مدير جديد</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .admin-form-container {
            width: 100%;
            max-width: 500px;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .form-title {
            text-align: center;
            color: #1e3c72;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .form-control {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #1e3c72;
            outline: none;
            box-shadow: 0 0 0 3px rgba(30, 60, 114, 0.1);
        }
        
        .btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(30, 60, 114, 0.3);
        }
        
        .result-box {
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            display: none;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .admin-list {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
        }
        
        .admin-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 4px solid #1e3c72;
        }
    </style>
</head>
<body>
    <div class="admin-form-container">
        <h1 class="form-title">
            <span>👑</span>
            إضافة مدير جديد
        </h1>
        
        <?php
        // معالجة النموذج
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // بيانات الاتصال
            $host = 'localhost';
            $dbname = 'travel_booking_system';
            $username = 'root';
            $password = '';
            
            try {
                $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // جمع البيانات
                $full_name = htmlspecialchars($_POST['full_name']);
                $email = htmlspecialchars($_POST['email']);
                $phone = htmlspecialchars($_POST['phone']);
                $plain_password = $_POST['password'];
                
                // التحقق من البيانات
                $errors = [];
                
                if (empty($full_name)) {
                    $errors[] = 'الاسم مطلوب';
                }
                
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'البريد الإلكتروني غير صالح';
                }
                
                if (strlen($plain_password) < 6) {
                    $errors[] = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل';
                }
                
                // التحقق من عدم وجود البريد
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                
                if ($stmt->rowCount() > 0) {
                    $errors[] = 'البريد الإلكتروني مسجل مسبقاً';
                }
                
                if (empty($errors)) {
                    // تشفير كلمة المرور
                    $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);
                    
                    // إضافة المدير
                    $stmt = $pdo->prepare("INSERT INTO users 
                        (full_name, email, password, phone, user_type, is_active, created_at) 
                        VALUES (?, ?, ?, ?, 'admin', 1, NOW())");
                    
                    $stmt->execute([$full_name, $email, $hashed_password, $phone]);
                    
                    $admin_id = $pdo->lastInsertId();
                    
                    echo '<div class="result-box success" style="display: block;">';
                    echo '<h3>✅ تم إضافة المدير بنجاح!</h3>';
                    echo '<div class="admin-item">';
                    echo '<strong>بيانات المدير الجديد:</strong><br>';
                    echo '🆔 المعرف: ' . $admin_id . '<br>';
                    echo '👤 الاسم: ' . $full_name . '<br>';
                    echo '📧 البريد: ' . $email . '<br>';
                    echo '📱 الهاتف: ' . $phone . '<br>';
                    echo '🔐 كلمة المرور: ' . $plain_password . '<br>';
                    echo '👑 الصلاحيات: مدير النظام<br>';
                    echo '</div>';
                    echo '<p style="margin-top: 15px;">يمكن تسجيل الدخول الآن باستخدام هذه البيانات.</p>';
                    echo '</div>';
                } else {
                    echo '<div class="result-box error" style="display: block;">';
                    echo '<h3>❌ حدثت الأخطاء التالية:</h3>';
                    echo '<ul>';
                    foreach ($errors as $error) {
                        echo '<li>' . $error . '</li>';
                    }
                    echo '</ul>';
                    echo '</div>';
                }
                
            } catch (PDOException $e) {
                echo '<div class="result-box error" style="display: block;">';
                echo '<h3>❌ خطأ في قاعدة البيانات</h3>';
                echo '<p>' . $e->getMessage() . '</p>';
                echo '</div>';
            }
        }
        ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">الاسم الكامل *</label>
                <input type="text" 
                       name="full_name" 
                       class="form-control" 
                       required 
                       placeholder="أدخل الاسم الكامل">
            </div>
            
            <div class="form-group">
                <label class="form-label">البريد الإلكتروني *</label>
                <input type="email" 
                       name="email" 
                       class="form-control" 
                       required 
                       placeholder="example@travel.com">
            </div>
            
            <div class="form-group">
                <label class="form-label">رقم الهاتف</label>
                <input type="tel" 
                       name="phone" 
                       class="form-control" 
                       placeholder="05xxxxxxxx">
            </div>
            
            <div class="form-group">
                <label class="form-label">كلمة المرور *</label>
                <input type="text" 
                       name="password" 
                       class="form-control" 
                       required 
                       value="Admin123"
                       placeholder="أدخل كلمة المرور">
                <small style="color: #666; display: block; margin-top: 5px;">
                    ⚠️ ستظهر كلمة المرور كنص واضح، احفظها في مكان آمن
                </small>
            </div>
            
            <button type="submit" class="btn">
                👑 إضافة مدير جديد
            </button>
        </form>
        
        <?php
        // عرض المديرين الحاليين
        try {
            if (!isset($pdo)) {
                $host = 'localhost';
                $dbname = 'travel_booking_system';
                $username = 'root';
                $password = '';
                $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
            }
            
            $stmt = $pdo->query("SELECT id, full_name, email, phone, created_at FROM users WHERE user_type = 'admin' ORDER BY created_at DESC");
            $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (count($admins) > 0) {
                echo '<div class="admin-list">';
                echo '<h3>👑 المديرون الحاليون:</h3>';
                foreach ($admins as $admin) {
                    echo '<div class="admin-item">';
                    echo '🆔 ' . $admin['id'] . ' | 👤 ' . $admin['full_name'];
                    echo '<br>📧 ' . $admin['email'];
                    if ($admin['phone']) {
                        echo ' | 📱 ' . $admin['phone'];
                    }
                    echo '<br><small>📅 ' . $admin['created_at'] . '</small>';
                    echo '</div>';
                }
                echo '</div>';
            }
        } catch (Exception $e) {
            // تجاهل الخطأ في العرض
        }
        ?>
        
        <div style="margin-top: 30px; padding: 15px; background: #f0f8ff; border-radius: 8px;">
            <h4>🔗 روابط سريعة:</h4>
            <div style="display: flex; gap: 10px; margin-top: 10px; flex-wrap: wrap;">
                <a href="login.php" style="padding: 8px 15px; background: #1e3c72; color: white; border-radius: 5px; text-decoration: none;">
                    تسجيل الدخول
                </a>
                <a href="admin/dashboard.php" style="padding: 8px 15px; background: #4CAF50; color: white; border-radius: 5px; text-decoration: none;">
                    لوحة التحكم
                </a>
                <a href="index.php" style="padding: 8px 15px; background: #6c757d; color: white; border-radius: 5px; text-decoration: none;">
                    الرئيسية
                </a>
            </div>
        </div>
    </div>
    
    <script>
        // تلقائي توليد كلمة مرور
        function generatePassword() {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
            let password = '';
            for (let i = 0; i < 10; i++) {
                password += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.querySelector('input[name="password"]').value = password;
        }
        
        // توليد كلمة مرور افتراضية
        document.addEventListener('DOMContentLoaded', function() {
            generatePassword();
        });
    </script>
</body>
</html>