<?php
// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'WatchPay Gateway Settings';

include __DIR__ . '/includes/layout-header.php';
include __DIR__ . '/pages/watchpay_settings.php';
include __DIR__ . '/includes/layout-footer.php';
