<?php
/**
 * Admin Panel Footer
 * Common footer for all admin pages
 */
if (!defined('ADMIN_LOADED')) {
    die('Direct access not allowed');
}
?>
    <script src="<?php echo BASE_URL; ?>/assets/js/admin.js"></script>
    <?php if (isset($extra_scripts) && is_array($extra_scripts)): ?>
        <?php foreach ($extra_scripts as $script): ?>
            <script src="<?php echo BASE_URL; ?>/assets/js/<?php echo htmlspecialchars($script); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>

