<?php
// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'Support - Game Problem';
$interval_title = 'Game Problems';
$prob_type = 'Game Problems';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include page layout view
include __DIR__ . '/pages/manage_support.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>