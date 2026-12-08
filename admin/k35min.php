<?php
// K3 5 Min Configurations
$page_title = 'K3 5 Min';
$interval_title = 'K3 5 Min';
$interval_seconds = 300;
$table_current_period = 'gelluonduhogu_kemuru_funf';
$table_manual_result = 'hastacalita_phalitansa_kemeru_funf';
$url_submit_prediction = 'itticina_geluvu_kemuru_funf.php';
$url_reset_prediction = 'maruhondisi_gellalu_kemuru_funf.php';
$url_live_bets = 'detavannunirvahisi_kemuru_funf.php';
$url_total_bet = 'ottu_gellaluhogiondu_kemuru_funf.php';

// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include dynamic K3 page layout view
include __DIR__ . '/pages/game-k3.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>