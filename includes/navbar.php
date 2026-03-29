<?php
// includes/navbar.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}
?>

<nav class="sidebar-nav">
    <div class="sidebar-logo">
        <div class="logo-icon">🚀</div>
        <div class="logo-text">لوحة التحكم</div>
        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <span><?php echo $_SESSION['user_name']; ?></span>
            <small><?php echo $_SESSION['user_type'] === 'admin' ? 'مدير' : 'مستخدم'; ?></small>
        </div>
    </div>
    
    <ul class="sidebar-menu">
        <?php if ($_SESSION['user_type'] === 'admin'): ?>
            <!-- قائمة المدير -->
            <li>
                <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>لوحة التحكم</span>
                </a>
            </li>
            <li>
                <a href="users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>إدارة المستخدمين</span>
                </a>
            </li>
            <li>
                <a href="add_admin.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'add_admin.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user-plus"></i>
                    <span>إضافة مدير</span>
                </a>
            </li>
            <li>
                <a href="trips.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'trips.php' ? 'active' : ''; ?>">
                    <i class="fas fa-plane"></i>
                    <span>إدارة الرحلات</span>
                </a>
            </li>
            <li>
                <a href="bookings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'bookings.php' ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-check"></i>
                    <span>إدارة الحجوزات</span>
                </a>
            </li>
            <li>
                <a href="reports.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-bar"></i>
                    <span>التقارير</span>
                </a>
            </li>
            <li>
                <a href="settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
                    <i class="fas fa-cog"></i>
                    <span>الإعدادات</span>
                </a>
            </li>
        <?php else: ?>
            <!-- قائمة المستخدم العادي -->
            <li>
                <a href="bookings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'bookings.php' ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-check"></i>
                    <span>حجوزاتي</span>
                </a>
            </li>
            <li>
                <a href="profile.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user-circle"></i>
                    <span>الملف الشخصي</span>
                </a>
            </li>
            <li>
                <a href="../index.php">
                    <i class="fas fa-search"></i>
                    <span>بحث عن رحلات</span>
                </a>
            </li>
        <?php endif; ?>
        
        <!-- روعام مشتركة -->
        <li class="menu-divider"></li>
        <li>
            <a href="../index.php">
                <i class="fas fa-home"></i>
                <span>الرئيسية</span>
            </a>
        </li>
        <li>
            <a href="../logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>تسجيل الخروج</span>
            </a>
        </li>
    </ul>
</nav>

<style>
    .sidebar-nav {
        width: 250px;
        background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%);
        color: white;
        height: 100vh;
        position: fixed;
        right: 0;
        top: 0;
        box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        display: flex;
        flex-direction: column;
    }
    
    .sidebar-logo {
        padding: 30px 20px;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .logo-icon {
        font-size: 3rem;
        margin-bottom: 10px;
    }
    
    .logo-text {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 15px;
    }
    
    .user-info {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
    }
    
    .user-info i {
        font-size: 2rem;
        color: rgba(255,255,255,0.8);
    }
    
    .user-info small {
        color: rgba(255,255,255,0.6);
        font-size: 0.8rem;
    }
    
    .sidebar-menu {
        list-style: none;
        padding: 20px 0;
        flex: 1;
        overflow-y: auto;
    }
    
    .sidebar-menu li {
        margin-bottom: 5px;
    }
    
    .sidebar-menu a {
        color: white;
        text-decoration: none;
        display: flex;
        align-items: center;
        padding: 15px 20px;
        transition: all 0.3s;
        border-right: 3px solid transparent;
    }
    
    .sidebar-menu a:hover,
    .sidebar-menu a.active {
        background: rgba(255,255,255,0.1);
        border-right-color: #4CAF50;
    }
    
    .sidebar-menu i {
        width: 30px;
        font-size: 1.1rem;
        margin-left: 10px;
    }
    
    .menu-divider {
        height: 1px;
        background: rgba(255,255,255,0.1);
        margin: 20px 0;
    }
    
    .logout-btn {
        color: #ff6b6b !important;
    }
    
    .logout-btn:hover {
        background: rgba(255,107,107,0.1) !important;
    }
</style>