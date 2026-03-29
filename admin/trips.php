<?php
// admin/trips.php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// التحقق من أن المستخدم مدير
if (!isAdmin()) {
    show_message('error', 'ليس لديك صلاحية للدخول إلى لوحة التحكم');
    redirect('../index.php');
}

$page_title = "إدارة الرحلات";

// جلب جميع الرحلات مع نوع النقل
try {
    $stmt = $pdo->query("SELECT t.*, tt.name as transport_type_name 
                         FROM trips t 
                         JOIN transport_types tt ON t.transport_type_id = tt.id 
                         ORDER BY t.departure_time DESC");
    $trips = $stmt->fetchAll();
} catch (PDOException $e) {
    log_error("خطأ في جلب الرحلات: " . $e->getMessage());
    $trips = [];
}

// جلب أنواع النقل للنموذج
$transport_types = get_transport_types();

// معالجة إضافة/تعديل رحلة
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_trip']) || isset($_POST['update_trip'])) {
        $transport_type_id = intval($_POST['transport_type_id']);
        $from_city = clean_input($_POST['from_city']);
        $to_city = clean_input($_POST['to_city']);
        $departure_time = $_POST['departure_time'];
        $arrival_time = $_POST['arrival_time'];
        $price = floatval($_POST['price']);
        $available_seats = intval($_POST['available_seats']);
        $notes = clean_input($_POST['notes'] ?? '');
        
        // التحقق من البيانات
        if (empty($from_city) || empty($to_city)) {
            $error = "يجب إدخال مدينتي المغادرة والوصول";
        } elseif ($departure_time >= $arrival_time) {
            $error = "وقت المغادرة يجب أن يكون قبل وقت الوصول";
        } elseif ($price <= 0) {
            $error = "السعر يجب أن يكون أكبر من صفر";
        } elseif ($available_seats <= 0) {
            $error = "عدد المقاعد يجب أن يكون أكبر من صفر";
        } else {
            try {
                if (isset($_POST['add_trip'])) {
                    // إضافة رحلة جديدة
                    $stmt = $pdo->prepare("INSERT INTO trips 
                                          (transport_type_id, from_city, to_city, 
                                           departure_time, arrival_time, price, 
                                           available_seats, notes) 
                                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $transport_type_id, $from_city, $to_city,
                        $departure_time, $arrival_time, $price,
                        $available_seats, $notes
                    ]);
                    
                    $message = "تم إضافة الرحلة بنجاح";
                } elseif (isset($_POST['update_trip'])) {
                    // تحديث رحلة موجودة
                    $trip_id = intval($_POST['trip_id']);
                    
                    $stmt = $pdo->prepare("UPDATE trips 
                                          SET transport_type_id = ?, from_city = ?, to_city = ?,
                                              departure_time = ?, arrival_time = ?, price = ?,
                                              available_seats = ?, notes = ?
                                          WHERE id = ?");
                    $stmt->execute([
                        $transport_type_id, $from_city, $to_city,
                        $departure_time, $arrival_time, $price,
                        $available_seats, $notes, $trip_id
                    ]);
                    
                    $message = "تم تحديث الرحلة بنجاح";
                }
                
                show_message('success', $message);
                redirect('trips.php');
                
            } catch (PDOException $e) {
                log_error("خطأ في حفظ الرحلة: " . $e->getMessage());
                $error = "حدث خطأ في حفظ الرحلة: " . $e->getMessage();
            }
        }
    }
    
    if (isset($_POST['delete_trip'])) {
        $trip_id = intval($_POST['trip_id']);
        
        try {
            // التحقق من وجود حجوزات لهذه الرحلة
            $stmt = $pdo->prepare("SELECT COUNT(*) as booking_count FROM bookings WHERE trip_id = ?");
            $stmt->execute([$trip_id]);
            $booking_count = $stmt->fetch()['booking_count'];
            
            if ($booking_count > 0) {
                $error = "لا يمكن حذف الرحلة لأن لها حجوزات. يمكنك إلغاؤها بدلاً من ذلك.";
            } else {
                $stmt = $pdo->prepare("DELETE FROM trips WHERE id = ?");
                $stmt->execute([$trip_id]);
                
                show_message('success', "تم حذف الرحلة بنجاح");
                redirect('trips.php');
            }
        } catch (PDOException $e) {
            log_error("خطأ في حذف الرحلة: " . $e->getMessage());
            $error = "حدث خطأ في حذف الرحلة";
        }
    }
    
    if (isset($_POST['toggle_status'])) {
        $trip_id = intval($_POST['trip_id']);
        $new_status = $_POST['new_status'];
        
        try {
            $stmt = $pdo->prepare("UPDATE trips SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $trip_id]);
            
            $status_text = [
                'active' => 'تفعيل',
                'cancelled' => 'إلغاء',
                'completed' => 'إكمال'
            ];
            
            show_message('success', "تم " . $status_text[$new_status] . " الرحلة بنجاح");
            redirect('trips.php');
            
        } catch (PDOException $e) {
            log_error("خطأ في تغيير حالة الرحلة: " . $e->getMessage());
            $error = "حدث خطأ في تغيير حالة الرحلة";
        }
    }
}

// جلب بيانات رحلة للتعديل
$edit_trip = null;
if (isset($_GET['edit'])) {
    $trip_id = intval($_GET['edit']);
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM trips WHERE id = ?");
        $stmt->execute([$trip_id]);
        $edit_trip = $stmt->fetch();
    } catch (PDOException $e) {
        log_error("خطأ في جلب بيانات الرحلة: " . $e->getMessage());
        $error = "حدث خطأ في جلب بيانات الرحلة";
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
        
        /* نموذج إضافة/تعديل رحلة */
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: <?php echo isset($_GET['add']) || isset($edit_trip) ? 'block' : 'none'; ?>;
        }
        
        .form-title {
            color: #1e3c72;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #eee;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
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
        
        /* جدول الرحلات */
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
        
        .status-active {
            color: #4CAF50;
            font-weight: bold;
        }
        
        .status-cancelled {
            color: #dc3545;
            font-weight: bold;
        }
        
        .status-completed {
            color: #6c757d;
            font-weight: bold;
        }
        
        .actions-cell {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.3s;
        }
        
        .btn-edit {
            background: #2196F3;
            color: white;
        }
        
        .btn-edit:hover {
            background: #0b7dda;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        .btn-delete:hover {
            background: #c82333;
        }
        
        .btn-cancel {
            background: #ff9800;
            color: white;
        }
        
        .btn-cancel:hover {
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
        
        /* تذييل الجدول */
        .table-footer {
            padding: 15px;
            background: #f8f9fa;
            text-align: center;
            border-top: 1px solid #eee;
        }
    </style>
    <script>
        function toggleForm() {
            const form = document.getElementById('trip-form');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
            window.scrollTo(0, 0);
        }
    </script>
</head>
<body>
    <!-- شريط التنقل الجانبي -->
    <nav class="sidebar">
        <div class="logo">
            <h2> لوحة التحكم</h2>
            <small style="color: #aaa;">إدارة النظام</small>
        </div>
        
        <ul class="nav-menu">
            <li><a href="dashboard.php"><i>🏠</i> الرئيسية</a></li>
            <li><a href="users.php"><i>👥</i> إدارة المستخدمين</a></li>
            <li><a href="trips.php" class="active"><i>✈️</i> إدارة الرحلات</a></li>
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
            <h1>إدارة الرحلات</h1>
            <div class="header-actions">
                <button onclick="toggleForm()" class="btn btn-primary">
                    <?php echo isset($edit_trip) ? 'إلغاء التعديل' : '➕ إضافة رحلة جديدة'; ?>
                </button>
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
        
        <?php if (isset($error)): ?>
            <div class="message error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <!-- نموذج إضافة/تعديل رحلة -->
        <div class="form-container" id="trip-form">
            <h2 class="form-title">
                <?php echo isset($edit_trip) ? '✏️ تعديل الرحلة' : '➕ إضافة رحلة جديدة'; ?>
            </h2>
            
            <form method="POST" action="">
                <?php if (isset($edit_trip)): ?>
                    <input type="hidden" name="trip_id" value="<?php echo $edit_trip['id']; ?>">
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="transport_type_id">نوع وسيلة النقل *</label>
                        <select name="transport_type_id" id="transport_type_id" class="form-control" required>
                            <option value="">اختر نوع النقل</option>
                            <?php foreach ($transport_types as $type): ?>
                                <option value="<?php echo $type['id']; ?>"
                                    <?php if (isset($edit_trip) && $edit_trip['transport_type_id'] == $type['id']) echo 'selected'; ?>>
                                    <?php echo $type['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="from_city">مدينة المغادرة *</label>
                        <input type="text" 
                               id="from_city" 
                               name="from_city" 
                               class="form-control" 
                               value="<?php echo isset($edit_trip) ? htmlspecialchars($edit_trip['from_city']) : ''; ?>" 
                               required 
                               placeholder="مثال: صنعاء">
                    </div>
                    
                    <div class="form-group">
                        <label for="to_city">مدينة الوصول *</label>
                        <input type="text" 
                               id="to_city" 
                               name="to_city" 
                               class="form-control" 
                               value="<?php echo isset($edit_trip) ? htmlspecialchars($edit_trip['to_city']) : ''; ?>" 
                               required 
                               placeholder="مثال: عدن">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="departure_time">تاريخ ووقت المغادرة *</label>
                        <input type="datetime-local" 
                               id="departure_time" 
                               name="departure_time" 
                               class="form-control" 
                               value="<?php echo isset($edit_trip) ? date('Y-m-d\TH:i', strtotime($edit_trip['departure_time'])) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="arrival_time">تاريخ ووقت الوصول *</label>
                        <input type="datetime-local" 
                               id="arrival_time" 
                               name="arrival_time" 
                               class="form-control" 
                               value="<?php echo isset($edit_trip) ? date('Y-m-d\TH:i', strtotime($edit_trip['arrival_time'])) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="price">السعر (ريال) *</label>
                        <input type="number" 
                               id="price" 
                               name="price" 
                               class="form-control" 
                               value="<?php echo isset($edit_trip) ? $edit_trip['price'] : ''; ?>" 
                               required 
                               min="1" 
                               step="0.01">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="available_seats">عدد المقاعد المتاحة *</label>
                        <input type="number" 
                               id="available_seats" 
                               name="available_seats" 
                               class="form-control" 
                               value="<?php echo isset($edit_trip) ? $edit_trip['available_seats'] : '50'; ?>" 
                               required 
                               min="1">
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">ملاحظات إضافية</label>
                        <textarea name="notes" 
                                  id="notes" 
                                  class="form-control" 
                                  rows="3"
                                  placeholder="أي ملاحظات حول الرحلة..."><?php echo isset($edit_trip) ? htmlspecialchars($edit_trip['notes']) : ''; ?></textarea>
                    </div>
                </div>
                
                <div style="display: flex; gap: 15px; margin-top: 30px;">
                    <?php if (isset($edit_trip)): ?>
                        <button type="submit" name="update_trip" class="btn btn-primary">
                            💾 حفظ التعديلات
                        </button>
                        <a href="trips.php" class="btn btn-secondary">إلغاء</a>
                    <?php else: ?>
                        <button type="submit" name="add_trip" class="btn btn-primary">
                            ➕ إضافة الرحلة
                        </button>
                        <button type="button" onclick="toggleForm()" class="btn btn-secondary">
                            إلغاء
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <!-- جدول الرحلات -->
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>نوع الرحلة</th>
                        <th>المسار</th>
                        <th>موعد المغادرة</th>
                        <th>موعد الوصول</th>
                        <th>السعر</th>
                        <th>المقاعد</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($trips)): ?>
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 40px; color: #666;">
                                لا توجد رحلات
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($trips as $trip): ?>
                        <tr>
                            <td><?php echo $trip['id']; ?></td>
                            <td><?php echo $trip['transport_type_name']; ?></td>
                            <td><?php echo $trip['from_city']; ?> → <?php echo $trip['to_city']; ?></td>
                            <td><?php echo date('Y-m-d H:i', strtotime($trip['departure_time'])); ?></td>
                            <td><?php echo date('Y-m-d H:i', strtotime($trip['arrival_time'])); ?></td>
                            <td style="color: #4CAF50; font-weight: bold;">
                                <?php echo $trip['price']; ?> ريال
                            </td>
                            <td>
                                <?php echo $trip['available_seats']; ?> مقعد
                            </td>
                            <td>
                                <?php if ($trip['status'] === 'active'): ?>
                                    <span class="status-active">✅ نشطة</span>
                                <?php elseif ($trip['status'] === 'cancelled'): ?>
                                    <span class="status-cancelled">❌ ملغية</span>
                                <?php else: ?>
                                    <span class="status-completed">✓ مكتملة</span>
                                <?php endif; ?>
                            </td>
                            <td class="actions-cell">
                                <a href="trips.php?edit=<?php echo $trip['id']; ?>" class="action-btn btn-edit">
                                    تعديل
                                </a>
                                
                                <?php if ($trip['status'] === 'active'): ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="trip_id" value="<?php echo $trip['id']; ?>">
                                        <input type="hidden" name="new_status" value="cancelled">
                                        <button type="submit" name="toggle_status" class="action-btn btn-cancel"
                                                onclick="return confirm('هل أنت متأكد من إلغاء هذه الرحلة؟')">
                                            إلغاء
                                        </button>
                                    </form>
                                <?php endif; ?>
                                
                                <?php if ($trip['status'] !== 'completed'): ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="trip_id" value="<?php echo $trip['id']; ?>">
                                        <input type="hidden" name="new_status" value="completed">
                                        <button type="submit" name="toggle_status" class="action-btn btn-edit"
                                                onclick="return confirm('هل أنت متأكد من إكمال هذه الرحلة؟')">
                                            إكمال
                                        </button>
                                    </form>
                                <?php endif; ?>
                                
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="trip_id" value="<?php echo $trip['id']; ?>">
                                    <button type="submit" name="delete_trip" class="action-btn btn-delete"
                                            onclick="return confirm('⚠️ تحذير: هل أنت متأكد من حذف هذه الرحلة؟')">
                                        حذف
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <div class="table-footer">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <strong>إجمالي الرحلات:</strong>
                        <span style="color: #1e3c72; font-weight: bold;"> <?php echo count($trips); ?></span>
                    </div>
                    <div>
                        <strong>الرحلات النشطة:</strong>
                        <span style="color: #4CAF50; font-weight: bold;">
                            <?php 
                            $active_count = 0;
                            foreach ($trips as $trip) {
                                if ($trip['status'] === 'active') $active_count++;
                            }
                            echo $active_count;
                            ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>