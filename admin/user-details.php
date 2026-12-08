<?php
// Set layout variables
$page_title = 'User Profile Details';

// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include layout view
include __DIR__ . '/pages/user-details.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>