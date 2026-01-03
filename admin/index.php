<?php
/**
 * Admin Panel Entry Point
 * This file handles automatic redirection based on authentication status
 * If user is logged in -> redirect to dashboard
 * If user is not logged in -> redirect to login
 */

require_once __DIR__ . '/config/config.php';

// Ensure BASE_URL is defined (for assets)
if (!defined('BASE_URL')) {
    define('BASE_URL', '/pam-trip/admin');
}

// Check if user is logged in
if (isLoggedIn()) {
    // User is logged in, redirect to dashboard
    header('Location: dashboard.php');
    exit();
} else {
    // User is not logged in, redirect to login
    header('Location: login.php');
    exit();
}
?>

