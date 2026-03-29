
<?php

include_once "../includes/header.php";
include_once "../includes/navbar.php";
include_once "../auth/session.php";
// requireLogin();

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM customer WHERE user_id = $user_id ORDER BY DATE DESC";
$result = mysqli_query($con, $query);
?>

<div class="my-reservations">
    <h1><i class="fas fa-calendar-check"></i> حجوزاتي</h1>
    
    <?php if(mysqli_num_rows($result) > 0): ?>
    <table class="reservations-table">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>البريد</th>
                <th>الهاتف</th>
                <th>التاريخ</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $counter = 1;
            while($row = mysqli_fetch_assoc($result)): 
                $status = '';
                $status_class = '';
                
                if(strtotime($row['DATE']) == strtotime(date('Y-m-d'))) {
                    $status = 'اليوم';
                    $status_class = 'status-today';
                } elseif(strtotime($row['DATE']) > strtotime(date('Y-m-d'))) {
                    $status = 'قادمة';
                    $status_class = 'status-upcoming';
                } else {
                    $status = 'منتهية';
                    $status_class = 'status-past';
                }
            ?>
            <tr>
                <td><?php echo $counter++; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo $row['DATE']; ?></td>
                <td><span class="status-badge <?php echo $status_class; ?>"><?php echo $status; ?></span></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div class="no-reservations">
        <i class="fas fa-calendar-times fa-3x"></i>
        <h3>لا توجد حجوزات لديك</h3>
        <p>يمكنك إضافة حجز جديد من <a href="../index.php">الصفحة الرئيسية</a></p>
    </div>
    <?php endif; ?>
 </div>
 <style>
 .my-reservations {
    padding: 20px;
    max-width: 1000px;
    margin: 0 auto;
}

.reservations-table {
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-top: 20px;
}

.reservations-table th {
    background: #34495e;
    color: white;
    padding: 15px;
    text-align: right;
}

.reservations-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #eee;
}

.status-badge {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.status-today {
    background: #fff3cd;
    color: #856404;
}

.status-upcoming {
    background: #d1ecf1;
    color: #0c5460;
}

.status-past {
    background: #f8d7da;
    color: #721c24;
}

.no-reservations {
    text-align: center;
    padding: 50px 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-top: 30px;
}

.no-reservations i {
    color: #ddd;
    margin-bottom: 20px;
}

.no-reservations h3 {
    color: #666;
    margin-bottom: 10px;
}
</style>

<?php include_once "../includes/footer.php"; ?>