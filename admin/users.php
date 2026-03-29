<?php
// admin/users.php
require_once '../includes/config.php';

// التحقق من أن المستخدم مدير
if (!isAdmin()) {
    // show_message('error', 'ليس لديك صلاحية للدخول إلى لوحة التحكم');
    redirect('../index.php');
}

$page_title = "إدارة المستخدمين";

// جلب جميع المستخدمين
try {
    $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    log_error("خطأ في جلب المستخدمين: " . $e->getMessage());
    $users = [];
}

// معالجة تغيير حالة المستخدم
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['toggle_status'])) {
        $user_id = intval($_POST['user_id']);
        $action = $_POST['action'];
        
        try {
            $stmt = $pdo->prepare("UPDATE users SET is_active = ? WHERE id = ?");
            $stmt->execute([$action === 'activate' ? 1 : 0, $user_id]);
            
            show_message('success', "تم " . ($action === 'activate' ? 'تفعيل' : 'تعطيل') . " الحساب بنجاح");
            redirect('users.php');
            
        } catch (PDOException $e) {
            log_error("خطأ في تغيير حالة المستخدم: " . $e->getMessage());
            show_message('error', 'حدث خطأ في تغيير حالة المستخدم');
        }
    }
    
    if (isset($_POST['change_role'])) {
        $user_id = intval($_POST['user_id']);
        $new_role = $_POST['user_type'];
        
        // منع تغيير دور المدير الرئيسي
        if ($user_id == 1) {
            show_message('error', 'لا يمكن تغيير دور المدير الرئيسي');
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE users SET user_type = ? WHERE id = ?");
                $stmt->execute([$new_role, $user_id]);
                
                show_message('success', "تم تغيير دور المستخدم بنجاح");
                redirect('users.php');
                
            } catch (PDOException $e) {
                log_error("خطأ في تغيير دور المستخدم: " . $e->getMessage());
                show_message('error', 'حدث خطأ في تغيير دور المستخدم');
            }
        }
    }
    
    if (isset($_POST['delete_user'])) {
        $user_id = intval($_POST['user_id']);
        
        // منع حذف المدير الرئيسي
        if ($user_id == 1) {
            show_message('error', 'لا يمكن حذف المدير الرئيسي');
        } else {
            try {
                // حذف المستخدم (سيتم حذف حجوزاته تلقائياً بسبب ON DELETE CASCADE)
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                
                show_message('success', "تم حذف المستخدم بنجاح");
                redirect('users.php');
                
            } catch (PDOException $e) {
                log_error("خطأ في حذف المستخدم: " . $e->getMessage());
                show_message('error', 'حدث خطأ في حذف المستخدم');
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
            display: flex;
        }
        
        /* شريط التنقل الجانبي */
        .sidebar {
            width: 250px;
            background: #1e3c72;
            color: white;
            height: 100vh;
            position: fixed;
            right: 0;
            top: 0;
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .logo {
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 30px;
        }
        
        .logo h2 {
            color: white;
            font-size: 1.5rem;
        }
        
        .nav-menu {
            list-style: none;
            padding: 0 20px;
        }
        
        .nav-menu li {
            margin-bottom: 10px;
        }
        
        .nav-menu a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 6px;
            transition: all 0.3s;
        }
        
        .nav-menu a:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .nav-menu a.active {
            background: rgba(255,255,255,0.2);
        }
        
        .nav-menu i {
            margin-left: 10px;
            width: 20px;
            text-align: center;
        }
        
        /* المحتوى الرئيسي */
        .main-content {
            flex: 1;
            margin-right: 250px;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            color: #1e3c72;
            font-size: 1.8rem;
        }
        
        .header-actions {
            display: flex;
            gap: 15px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.3s;
        }
        
        .btn-primary {
            background: #4CAF50;
            color: white;
        }
        
        .btn-primary:hover {
            background: #45a049;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        /* جدول المستخدمين */
        .table-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: right;
            color: #1e3c72;
            border-bottom: 2px solid #eee;
            font-weight: bold;
        }
        
        .data-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }
        
        .data-table tr:hover {
            background: #f8f9fa;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .status-active {
            color: #4CAF50;
            font-weight: bold;
        }
        
        .status-inactive {
            color: #dc3545;
            font-weight: bold;
        }
        
        .user-role {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: bold;
        }
        
        .role-admin {
            background: #1e3c72;
            color: white;
        }
        
        .role-user {
            background: #6c757d;
            color: white;
        }
        
        .actions-cell {
            display: flex;
            gap: 8px;
        }
        
        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.3s;
        }
        
        .btn-activate {
            background: #4CAF50;
            color: white;
        }
        
        .btn-activate:hover {
            background: #45a049;
        }
        
        .btn-deactivate {
            background: #dc3545;
            color: white;
        }
        
        .btn-deactivate:hover {
            background: #c82333;
        }
        
        .btn-delete {
            background: #6c757d;
            color: white;
        }
        
        .btn-delete:hover {
            background: #5a6268;
        }
        
        .btn-promote {
            background: #ff9800;
            color: white;
        }
        
        .btn-promote:hover {
            background: #e68a00;
        }
        
        /* رسائل النظام */
        .message {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* البحث */
        .search-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .search-form {
            display: flex;
            gap: 10px;
        }
        
        .search-input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
        }
        
        .search-btn {
            background: #1e3c72;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- شريط التنقل الجانبي -->
    <nav class="sidebar">
        <div class="logo">
            <h2>🚀 لوحة التحكم</h2>
            <small style="color: #aaa;">إدارة النظام</small>
        </div>
        
        <ul class="nav-menu">
            <li><a href="dashboard.php"><i>🏠</i> الرئيسية</a></li>
            <li><a href="users.php" class="active"><i>👥</i> إدارة المستخدمين</a></li>
            <li><a href="trips.php"><i>✈️</i> إدارة الرحلات</a></li>
            <li><a href="bookings.php"><i>🎫</i> إدارة الحجوزات</a></li>
            <li><a href="reports.php"><i>📊</i> التقارير</a></li>
            <li><a href="settings.php"><i>⚙️</i> الإعدادات</a></li>
            <li><a href="../index.php"><i>🌐</i> زيارة الموقع</a></li>
            <li><a href="../logout.php"><i>🚪</i> تسجيل الخروج</a></li>
        </ul>
    </nav>
    
    <!-- المحتوى الرئيسي -->
    <div class="main-content">
        <!-- رأس الصفحة -->
        <div class="header">
            <h1>إدارة المستخدمين</h1>
            <div class="header-actions">
                <a href="dashboard.php" class="btn btn-secondary">العودة</a>
            </div>
        </div>
        
        <!-- عرض الرسائل -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="message <?php echo $_SESSION['message']['type']; ?>">
                <?php echo $_SESSION['message']['text']; ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        
        <!-- مربع البحث -->
        <div class="search-box">
            <form method="GET" action="" class="search-form">
                <input type="text" 
                       name="search" 
                       class="search-input" 
                       placeholder="ابحث عن مستخدم بالاسم أو البريد..."
                       value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit" class="search-btn">بحث</button>
            </form>
        </div>
        
        <!-- جدول المستخدمين -->
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الصورة</th>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>نوع الحساب</th>
                        <th>حالة الحساب</th>
                        <th>تاريخ التسجيل</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 40px; color: #666;">
                                لا توجد مستخدمين
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td>
                                <?php
                                $avatar_path = '../assets/images/avatars/' . $user['avatar'];
                                if (!file_exists($avatar_path)) {
                                    $avatar_path = '../assets/images/avatars/default.png';
                                }
                                ?>
                                <img src="<?php echo $avatar_path; ?>" alt="صورة المستخدم" class="user-avatar">
                            </td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <span class="user-role role-<?php echo $user['user_type']; ?>">
                                    <?php echo $user['user_type'] === 'admin' ? 'مدير' : 'مستخدم'; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($user['is_active']): ?>
                                    <span class="status-active">✅ نشط</span>
                                <?php else: ?>
                                    <span class="status-inactive">❌ غير نشط</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                            <td class="actions-cell">
                                <?php if ($user['id'] != 1): // لا تظهر إجراءات للمدير الرئيسي ?>
                                    <?php if ($user['is_active']): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <input type="hidden" name="action" value="deactivate">
                                            <button type="submit" name="toggle_status" class="action-btn btn-deactivate"
                                                    onclick="return confirm('هل أنت متأكد من تعطيل هذا الحساب؟')">
                                                تعطيل
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <input type="hidden" name="action" value="activate">
                                            <button type="submit" name="toggle_status" class="action-btn btn-activate"
                                                    onclick="return confirm('هل أنت متأكد من تفعيل هذا الحساب؟')">
                                                تفعيل
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <?php if ($user['user_type'] === 'user'): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <input type="hidden" name="user_type" value="admin">
                                            <button type="submit" name="change_role" class="action-btn btn-promote"
                                                    onclick="return confirm('هل أنت متأكد من ترقية هذا المستخدم إلى مدير؟')">
                                                ترقية
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <input type="hidden" name="user_type" value="user">
                                            <button type="submit" name="change_role" class="action-btn btn-deactivate"
                                                    onclick="return confirm('هل أنت متأكد من تغيير دور هذا المدير إلى مستخدم؟')">
                                                إزالة المدير
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <button type="submit" name="delete_user" class="action-btn btn-delete"
                                                onclick="return confirm('⚠️ تحذير: سيتم حذف جميع حجوزات هذا المستخدم أيضاً.\nهل أنت متأكد من حذف هذا المستخدم؟')">
                                            حذف
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span style="color: #666; font-size: 0.9rem;">المدير الرئيسي</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- إحصائيات -->
        <div style="margin-top: 30px; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="color: #1e3c72; margin-bottom: 15px;">إحصائيات المستخدمين</h3>
            <div style="display: flex; gap: 30px; flex-wrap: wrap;">
                <div>
                    <strong>إجمالي المستخدمين:</strong>
                    <span style="color: #1e3c72; font-weight: bold;"> <?php echo count($users); ?></span>
                </div>
                <div>
                    <strong>المديرين:</strong>
                    <span style="color: #1e3c72; font-weight: bold;">
                        <?php 
                        $admin_count = 0;
                        foreach ($users as $user) {
                            if ($user['user_type'] === 'admin') $admin_count++;
                        }
                        echo $admin_count;
                        ?>
                    </span>
                </div>
                <div>
                    <strong>المستخدمين النشطين:</strong>
                    <span style="color: #4CAF50; font-weight: bold;">
                        <?php 
                        $active_count = 0;
                        foreach ($users as $user) {
                            if ($user['is_active']) $active_count++;
                        }
                        echo $active_count;
                        ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>