<?php
// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

$tem = date("Y-m-d H:i:s");
$timestamp = strtotime($tem);
$newTimestamp = $timestamp - 60 * 60 * 24;
$startDate = date("Y-m-d 00:00:00", $newTimestamp);
$endDate = date("Y-m-d H:i:s", $timestamp);
$newDate = date("Y-m-d H:i:s", $newTimestamp);

$page_title = 'Daily Salary Management';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include page layout view
include __DIR__ . '/pages/manage_salary.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>