<?php
// includes/functions.php

require_once 'config.php';

/**
 * تنظيف وإعداد بيانات المدخلات
 */
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * تسجيل خطأ في السجلات
 */
function log_error($message) {
    $log_file = 'logs/error.log';
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] $message\n";
    file_put_contents($log_file, $log_message, FILE_APPEND);
}

/**
 * عرض رسالة للمستخدم
 */
function show_message($type, $message) {
    $_SESSION['message'] = [
        'type' => $type, // success, error, warning, info
        'text' => $message
    ];
}

/**
 * التحقق من البريد الإلكتروني
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * التحقق من تاريخ الميلاد
 */
function validate_birth_date($date) {
    $date_obj = DateTime::createFromFormat('Y-m-d', $date);
    return $date_obj && $date_obj->format('Y-m-d') === $date;
}

/**
 * جلب معلومات المستخدم
 */
function get_user_by_id($user_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        log_error("خطأ في جلب بيانات المستخدم: " . $e->getMessage());
        return false;
    }
}

/**
 * جلب الرحلات المتاحة
 */
function get_available_trips($from = null, $to = null, $date = null) {
    global $pdo;
    try {
        $sql = "SELECT t.*, tt.name as transport_type 
                FROM trips t 
                JOIN transport_types tt ON t.transport_type_id = tt.id 
                WHERE t.status = 'active' AND t.available_seats > 0";
        
        $params = [];
        
        if ($from) {
            $sql .= " AND t.from_city LIKE ?";
            $params[] = "%$from%";
        }
        
        if ($to) {
            $sql .= " AND t.to_city LIKE ?";
            $params[] = "%$to%";
        }
        
        if ($date) {
            $sql .= " AND DATE(t.departure_time) = ?";
            $params[] = $date;
        }
        
        $sql .= " ORDER BY t.departure_time ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        log_error("خطأ في جلب الرحلات: " . $e->getMessage());
        return [];
    }
}

/**
 * جلب أنواع وسائل النقل
 */
function get_transport_types() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM transport_types ORDER BY name");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        log_error("خطأ في جلب أنواع النقل: " . $e->getMessage());
        return [];
    }
}
?>