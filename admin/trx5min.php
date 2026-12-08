<?php
// TRX 5 Min Configurations
$page_title = 'TRX 5 Min';
$interval_title = 'TRX 5 Min';
$interval_seconds = 300;
$table_current_period = 'gelluonduhogu_trx5';
$table_manual_result = 'hastacalita_phalitansa_trx5';
$url_submit_prediction = 'itticina_geluvu_trx_funf.php';
$url_reset_prediction = 'maruhondisi_gellalu_trx_funf.php';
$url_live_bets = 'detavannunirvahisi_trx_funf.php';
$url_total_bet = 'ottu_gellaluhogiondu_trx_funf.php';
$url_betting_data = 'mottavannupadeyiri_trx_funf.php';

// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include dynamic Wingo page layout view (identical structure)
include __DIR__ . '/pages/game-wingo.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>
