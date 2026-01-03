<?php
/**
 * Admin Dashboard
 * Main dashboard page for admin panel
 */
define('ADMIN_LOADED', true);
require_once __DIR__ . '/config/config.php';
requireLogin(); // Ensure user is logged in

$conn = getDBConnection();

// Get dashboard statistics
$stats = [];

// Total admin users
$result = $conn->query("SELECT COUNT(*) as total FROM admin_users WHERE status = 'active'");
$stats['total_admins'] = $result->fetch_assoc()['total'];

// You can add more statistics queries here as needed
// For example: bookings, inquiries, etc.

$admin_name = getAdminName();
$page_title = 'Dashboard';

// Include header
include __DIR__ . '/includes/header.php';
?>

<!-- Main Content -->
<div class="main-content">
    <!-- Header -->
    <div class="header">
        <h1>Dashboard</h1>
        <div class="user-info">
            <div class="user-name">
                <span class="name"><?php echo htmlspecialchars($admin_name); ?></span>
                <span class="role"><?php echo ucfirst(str_replace('_', ' ', getAdminRole())); ?></span>
            </div>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </div>
    
    <!-- Welcome Section -->
    <div class="welcome-section">
        <h2>Welcome back, <?php echo htmlspecialchars($admin_name); ?>!</h2>
        <p>Here's what's happening with your admin panel today.</p>
    </div>
    
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-card-header">
                <span class="stat-card-title">Total Admins</span>
                <div class="stat-card-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
            </div>
            <div class="stat-card-value"><?php echo $stats['total_admins']; ?></div>
            <div class="stat-card-change">Active administrators</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-card-header">
                <span class="stat-card-title">Bookings</span>
                <div class="stat-card-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
            <div class="stat-card-value">0</div>
            <div class="stat-card-change">Total bookings</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-card-header">
                <span class="stat-card-title">Inquiries</span>
                <div class="stat-card-icon">
                    <i class="fas fa-envelope"></i>
                </div>
            </div>
            <div class="stat-card-value">0</div>
            <div class="stat-card-change">Pending inquiries</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-card-header">
                <span class="stat-card-title">Services</span>
                <div class="stat-card-icon">
                    <i class="fas fa-car"></i>
                </div>
            </div>
            <div class="stat-card-value">0</div>
            <div class="stat-card-change">Active services</div>
        </div>
    </div>
    
    <!-- Content Card -->
    <div class="content-card">
        <h2>Quick Actions</h2>
        <p>Welcome to the Pam Trip Admin Panel. Use the sidebar menu to navigate through different sections.</p>
        <p style="margin-top: 15px; color: var(--text-light);">More features will be added here as the admin panel grows.</p>
    </div>
</div>

<?php
// Include footer
include __DIR__ . '/includes/footer.php';
?>

