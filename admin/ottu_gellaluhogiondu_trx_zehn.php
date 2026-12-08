<?php 
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

try {
    $stmt_period = $pdo->query("SELECT atadaaidi FROM gelluonduhogu_trx10 ORDER BY kramasankhye DESC LIMIT 1");
    $periodid = $stmt_period->fetch()['atadaaidi'] ?? null;

    if ($periodid) {
        $stmt_total = $pdo->prepare("SELECT (SUM(ketebida)-(SUM(ketebida)/100*2)) as totalamount FROM `bajikattuttate_trx10` WHERE `kalaparichaya` = ?");
        $stmt_total->execute([$periodid]);
        $totalamount = safe_amount($stmt_total->fetch()['totalamount'] ?? 0);
        echo money_format_safe($totalamount);
    } else {
        echo "0.00";
    }
} catch (\Exception $e) {
    error_log("Error in ottu_gellaluhogiondu_trx_zehn.php: " . $e->getMessage());
    echo "0.00";
}
?>
