<?php
// 5D 1 Min Configurations
$page_title = '5D 1 Min';
$interval_title = '5D 1 Min';
$interval_seconds = 60;
$table_current_period = 'gelluonduhogu_aidudi';
$table_manual_result = 'hastacalita_phalitansa_aidudi';
$url_submit_prediction = 'itticina_geluvu_aidudi.php';
$url_reset_prediction = 'maruhondisi_gellalu_aidudi.php';
$url_live_bets = 'detavannunirvahisi_aidudi.php';
$url_total_bet = 'ottu_gellaluhogiondu_aidudi.php';

// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include dynamic 5D page layout view
include __DIR__ . '/pages/game-5d.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>