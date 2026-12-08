<?php
// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'Finance - Gateway Payouts';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include page layout view
include __DIR__ . '/pages/manage_gateway_withdraw.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>