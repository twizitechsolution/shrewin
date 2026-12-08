<?php
// Set layout variable
$page_title = 'Dashboard';

// Secure wrapper entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include Main Content view
include __DIR__ . '/pages/dashboard.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>