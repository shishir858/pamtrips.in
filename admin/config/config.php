<?php
/**
 * Admin Panel Configuration File
 * Database configuration and common functions
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pam_trip');

// Base URL configuration (for assets and links)
if (!defined('BASE_URL')) {
    $script_dir = dirname($_SERVER['SCRIPT_NAME']);
    // Remove trailing slash and ensure it ends with /admin
    $base_path = rtrim($script_dir, '/');
    // If we're in admin folder, use that, otherwise assume /pam-trip/admin
    if (strpos($base_path, '/admin') !== false) {
        define('BASE_URL', $base_path);
    } else {
        define('BASE_URL', '/pam-trip/admin');
    }
}

// Create database connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

// Redirect to login if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

// Logout function
function logout() {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}

// Get admin name
function getAdminName() {
    return $_SESSION['admin_name'] ?? $_SESSION['admin_username'] ?? 'Admin';
}

// Get admin role
function getAdminRole() {
    return $_SESSION['admin_role'] ?? 'admin';
}
?>

