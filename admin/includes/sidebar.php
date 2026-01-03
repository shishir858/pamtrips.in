<?php
/**
 * Admin Panel Sidebar
 * Navigation menu for admin panel
 */
if (!defined('ADMIN_LOADED')) {
    die('Direct access not allowed');
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <h2>Pam Trip</h2>
        <p>Admin Panel</p>
    </div>
    
    <ul class="sidebar-menu">
        <li>
            <a href="<?php echo BASE_URL; ?>/dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fas fa-users"></i>
                <span>Admin Users</span>
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fas fa-calendar-check"></i>
                <span>Bookings</span>
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fas fa-envelope"></i>
                <span>Inquiries</span>
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fas fa-car"></i>
                <span>Services</span>
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fas fa-map-marked-alt"></i>
                <span>Tour Packages</span>
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </li>
        <li>
            <a href="<?php echo BASE_URL; ?>/logout.php">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</div>

