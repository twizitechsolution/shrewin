<?php
// WinGo 1 Min Configurations
$page_title = 'WinGo 1 Min';
$interval_title = 'WinGo 1 Min';
$interval_seconds = 60;
$table_current_period = 'gelluonduhogu';
$table_manual_result = 'hastacalita_phalitansa';
$url_submit_prediction = 'itticina_geluvu.php';
$url_reset_prediction = 'maruhondisi_gellalu.php';
$url_live_bets = 'detavannunirvahisi.php';
$url_total_bet = 'ottu_gellaluhogiondu.php';
$url_betting_data = 'mottavannupadeyiri.php';

// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include dynamic Wingo page layout view
include __DIR__ . '/pages/game-wingo.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>