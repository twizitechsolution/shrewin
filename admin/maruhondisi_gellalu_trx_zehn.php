<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    try {
        $pdo->query("UPDATE hastacalita_phalitansa_trx10 SET sthiti='0'");
        log_activity($pdo, $_SESSION['unohs'], "reset_trx10_prediction", null, "Reset TRX 10 Min prediction control");
        echo "1";
    } catch (\Exception $e) {
        error_log("Error in maruhondisi_gellalu_trx_zehn.php: " . $e->getMessage());
        echo "0";
    }
}
?>
