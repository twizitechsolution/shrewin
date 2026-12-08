<?php
// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'Support - Deposit Problem';
$interval_title = 'Deposit Issues';
$prob_type = 'Deposit Not Receive';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include page layout view
include __DIR__ . '/pages/manage_support.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>