<?php
// Set layout variables
$page_title = 'Manage Users';

// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include users page content
include __DIR__ . '/pages/users.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>