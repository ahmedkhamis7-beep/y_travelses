<?php
require_once 'config.php';

/**
 * تنظيف وإعداد بيانات المدخلات
 */
function clean_input($data) {
    if ($data === null) {
        return '';
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * التحقق من تسجيل الدخول
 */
function check_login() {
    return isset($_SESSION['user_id']);
}

/**
 * تسجيل الدخول
 */
function login_user($email, $password) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if (!$user) {
            return ['success' => false, 'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة'];
        }
        
        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة'];
        }
        
        // إنشاء الجلسة
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_type'] = $user['user_type'];
        $_SESSION['user_email'] = $user['email'];
        
        // تذكرني (Cookies)
        if (isset($_POST['remember'])) {
            setcookie('user_email', $email, time() + (86400 * 30), "/");
            setcookie('user_token', md5($user['password']), time() + (86400 * 30), "/");
        }
        
        return ['success' => true, 'message' => 'تم تسجيل الدخول بنجاح'];
        
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'حدث خطأ في تسجيل الدخول: ' . $e->getMessage()];
    }
}

/**
 * تسجيل مستخدم جديد
 */
function register_user($data) {
    global $pdo;
    
    $full_name = clean_input($data['full_name'] ?? '');
    $email = clean_input($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $phone = clean_input($data['phone'] ?? '');
    $birth_date = $data['birth_date'] ?? null;
    
    if (empty($full_name) || empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'جميع الحقول المطلوبة يجب ملؤها'];
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'البريد الإلكتروني مسجل مسبقاً'];
        }
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, phone, birth_date) 
                              VALUES (?, ?, ?, ?, ?)");
        
        $stmt->execute([$full_name, $email, $hashed_password, $phone, $birth_date]);
        
        return [
            'success' => true,
            'message' => 'تم التسجيل بنجاح، يمكنك تسجيل الدخول الآن',
            'user_id' => $pdo->lastInsertId()
        ];
        
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'حدث خطأ في التسجيل: ' . $e->getMessage()];
    }
}
?>
sds