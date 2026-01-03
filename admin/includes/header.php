<?php
/**
 * Admin Panel Header
 * Common header for all admin pages
 */
if (!defined('ADMIN_LOADED')) {
    die('Direct access not allowed');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Admin Panel - Pam Trip</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin.css">
</head>
<body>
    <?php if (isLoggedIn()): ?>
    <!-- Sidebar -->
    <?php include __DIR__ . '/sidebar.php'; ?>
    <?php endif; ?>

