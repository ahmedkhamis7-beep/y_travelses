<?php
// user/profile.php
require_once 'config.php';
// require_once '../includes/functions.php';

// التحقق من تسجيل الدخول
if (!isLoggedIn()) {
    redirect('../login.php');
}

$page_title = "الملف الشخصي";

// جلب بيانات المستخدم الحالي
// $user = get_user_by_id($_SESSION['user_id']);
// if (!$user) {
//     show_message('error', 'المستخدم غير موجود');
//     redirect('../index.php');
// }

// معالجة تحديث البيانات
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        // تحديث البيانات الأساسية
        $full_name = clean_input($_POST['full_name']);
        $phone = clean_input($_POST['phone'] ?? '');
        $birth_date = $_POST['birth_date'] ?? null;
        
        if ($birth_date && !validate_birth_date($birth_date)) {
            $error = "تاريخ الميلاد غير صالح";
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE users 
                                      SET full_name = ?, phone = ?, birth_date = ? 
                                      WHERE id = ?");
                $stmt->execute([$full_name, $phone, $birth_date, $_SESSION['user_id']]);
                
                // تحديث الجلسة
                $_SESSION['user_name'] = $full_name;
                
                show_message('success', 'تم تحديث البيانات بنجاح');
                redirect('profile.php');
            } catch (PDOException $e) {
                log_error("خطأ في تحديث الملف الشخصي: " . $e->getMessage());
                $error = "حدث خطأ في تحديث البيانات";
            }
        }
    }
    
    if (isset($_POST['change_password'])) {
        // تغيير كلمة المرور
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if (!password_verify($current_password, $user['password'])) {
            $error = "كلمة المرور الحالية غير صحيحة";
        } elseif ($new_password !== $confirm_password) {
            $error = "كلمة المرور الجديدة غير متطابقة";
        } elseif (strlen($new_password) < 6) {
            $error = "كلمة المرور الجديدة يجب أن تكون 6 أحرف على الأقل";
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            try {
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hashed_password, $_SESSION['user_id']]);
                
                show_message('success', 'تم تغيير كلمة المرور بنجاح');
                redirect('profile.php');
            } catch (PDOException $e) {
                log_error("خطأ في تغيير كلمة المرور: " . $e->getMessage());
                $error = "حدث خطأ في تغيير كلمة المرور";
            }
        }
    }
    
    // معالجة رفع الصورة
    if (isset($_POST['update_avatar']) && isset($_FILES['avatar'])) {
        $avatar = $_FILES['avatar'];
        
        if ($avatar['error'] === UPLOAD_ERR_OK) {
            // التحقق من نوع الملف
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $file_type = mime_content_type($avatar['tmp_name']);
            
            if (!in_array($file_type, $allowed_types)) {
                $error = "نوع الملف غير مسموح. المسموح: JPG, PNG, GIF";
            } elseif ($avatar['size'] > 2 * 1024 * 1024) { // 2MB
                $error = "حجم الملف كبير جداً. الحد الأقصى 2MB";
            } else {
                // إنشاء اسم فريد للملف
                $file_extension = pathinfo($avatar['name'], PATHINFO_EXTENSION);
                $new_filename = uniqid() . '_' . $_SESSION['user_id'] . '.' . $file_extension;
                $upload_path = '../assets/images/avatars/' . $new_filename;
                
                // إنشاء المجلد إذا لم يكن موجوداً
                if (!is_dir('../assets/images/avatars/')) {
                    mkdir('../assets/images/avatars/', 0777, true);
                }
                
                if (move_uploaded_file($avatar['tmp_name'], $upload_path)) {
                    // حذف الصورة القديمة إذا لم تكن الافتراضية
                    if ($user['avatar'] !== 'default.png') {
                        $old_file = '../assets/images/avatars/' . $user['avatar'];
                        if (file_exists($old_file)) {
                            unlink($old_file);
                        }
                    }
                    
                    // تحديث قاعدة البيانات
                    $stmt = $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?");
                    $stmt->execute([$new_filename, $_SESSION['user_id']]);
                    
                    show_message('success', 'تم تحديث الصورة بنجاح');
                    redirect('profile.php');
                } else {
                    $error = "حدث خطأ في رفع الصورة";
                }
            }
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
        
        .profile-container {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 40px;
            margin-top: 30px;
        }
        
        @media (max-width: 768px) {
            .profile-container {
                grid-template-columns: 1fr;
            }
        }
        
        .profile-sidebar {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .profile-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .avatar-container {
            margin-bottom: 25px;
        }
        
        .avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #1e3c72;
            margin: 0 auto 20px;
            display: block;
        }
        
        .user-info h2 {
            color: #1e3c72;
            margin-bottom: 10px;
        }
        
        .user-info p {
            color: #666;
            margin-bottom: 8px;
        }
        
        .form-section {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 1px solid #eee;
        }
        
        .form-section h3 {
            color: #1e3c72;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid #1e3c72;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
        }
        
        .btn {
            background: #4CAF50;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s;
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
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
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
                <a href="../index.php" class="logo"> سفري</a>
                <nav class="nav-links">
                    <span>مرحباً، <?php echo $_SESSION['user_name']; ?></span>
                    <a href="../index.php">الرئيسية</a>
                    <a href="bookings.php">حجوزاتي</a>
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
        
        <h1 style="text-align: center; margin: 30px 0; color: #1e3c72;">الملف الشخصي</h1>
        
        <div class="profile-container">
            <!-- الشريط الجانبي -->
            <div class="profile-sidebar">
                <div class="avatar-container">
                    <?php
                    $avatar_path = '../assets/images/avatars/' . $user['avatar'];
                    if (!file_exists($avatar_path)) {
                        $avatar_path = '../assets/images/avatars/default.png';
                    }
                    ?>
                    <img src="<?php echo $avatar_path; ?>" alt="الصورة الشخصية" class="avatar">
                    
                    <form method="POST" action="" enctype="multipart/form-data" style="margin-top: 20px;">
                        <div class="form-group">
                            <input type="file" name="avatar" id="avatar" accept="image/*" style="display: none;">
                            <label for="avatar" class="btn" style="cursor: pointer; display: block;">
                                تغيير الصورة
                            </label>
                        </div>
                        <button type="submit" name="update_avatar" class="btn btn-secondary" style="width: 100%;">
                            حفظ الصورة
                        </button>
                    </form>
                </div>
                
                <div class="user-info">
                    <h2><?php echo $user['full_name']; ?></h2>
                    <p><strong>البريد الإلكتروني:</strong> <?php echo $user['email']; ?></p>
                    <?php if ($user['phone']): ?>
                        <p><strong>الهاتف:</strong> <?php echo $user['phone']; ?></p>
                    <?php endif; ?>
                    <?php if ($user['birth_date']): ?>
                        <p><strong>تاريخ الميلاد:</strong> <?php echo $user['birth_date']; ?></p>
                    <?php endif; ?>
                    <p><strong>تاريخ التسجيل:</strong> <?php echo date('Y-m-d', strtotime($user['created_at'])); ?></p>
                </div>
            </div>
            
            <!-- المحتوى الرئيسي -->
            <div class="profile-content">
                <!-- تحديث البيانات الأساسية -->
                <div class="form-section">
                    <h3>تحديث البيانات الشخصية</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="full_name">الاسم الكامل</label>
                            <input type="text" 
                                   id="full_name" 
                                   name="full_name" 
                                   class="form-control" 
                                   value="<?php echo $user['full_name']; ?>" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">رقم الهاتف</label>
                            <input type="tel" 
                                   id="phone" 
                                   name="phone" 
                                   class="form-control" 
                                   value="<?php echo $user['phone'] ?? ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="birth_date">تاريخ الميلاد</label>
                            <input type="date" 
                                   id="birth_date" 
                                   name="birth_date" 
                                   class="form-control" 
                                   value="<?php echo $user['birth_date'] ?? ''; ?>">
                        </div>
                        
                        <button type="submit" name="update_profile" class="btn">
                            حفظ التغييرات
                        </button>
                    </form>
                </div>
                
                <!-- تغيير كلمة المرور -->
                <div class="form-section">
                    <h3>تغيير كلمة المرور</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="current_password">كلمة المرور الحالية</label>
                            <input type="password" 
                                   id="current_password" 
                                   name="current_password" 
                                   class="form-control" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password">كلمة المرور الجديدة</label>
                            <input type="password" 
                                   id="new_password" 
                                   name="new_password" 
                                   class="form-control" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">تأكيد كلمة المرور الجديدة</label>
                            <input type="password" 
                                   id="confirm_password" 
                                   name="confirm_password" 
                                   class="form-control" 
                                   required>
                        </div>
                        
                        <button type="submit" name="change_password" class="btn">
                            تغيير كلمة المرور
                        </button>
                    </form>
                </div>
                
                <!-- معلومات الحساب -->
                <div class="form-section">
                    <h3>معلومات الحساب</h3>
                    <div class="form-group">
                        <label>نوع الحساب:</label>
                        <p><?php echo $user['user_type'] === 'admin' ? 'مدير' : 'مستخدم'; ?></p>
                    </div>
                    
                    <div class="form-group">
                        <label>حالة الحساب:</label>
                        <p><?php echo $user['is_active'] ? 'نشط' : 'غير نشط'; ?></p>
                    </div>
                    
                    <div class="form-group">
                        <a href="bookings.php" class="btn btn-secondary">عرض جميع الحجوزات</a>
                        <a href="../index.php" class="btn" style="background: #1e3c72;">البحث عن رحلات جديدة</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- تذييل الصفحة -->
    <footer>
        <div class="container">
            <p>© 2025 نظام حجز تذاكر السفر. جميع الحقوق محفوظة.المصمم احمد خميس</p>
        </div>
    </footer>
</body>
</html>