<?php
/**
 * WatchPay 1-Hour Unpaid Order Expiry Worker
 * Run via CLI cron / PM2 every 1-5 minutes: php watchpay_expire.php
 */
date_default_timezone_set('Asia/Kolkata');

require_once __DIR__ . '/pay/db_connection.php';
require_once __DIR__ . '/includes/watchpay.php';

watchpay_ensure_tables($conn);
$settings = watchpay_get_settings($conn);

// Process pending watchpay deposits older than 60 minutes in small batches
$sql = "
    SELECT id, user_id, amount, mch_order_no
    FROM `deposits`
    WHERE `gateway` = 'watchpay'
      AND `status` = 'pending'
      AND `created_at` <= (NOW() - INTERVAL 60 MINUTE)
    ORDER BY `id` ASC
    LIMIT 20
";
$res = $conn->query($sql);
if (!$res || $res->num_rows === 0) {
    exit(0);
}

$expiredCount = 0;
$approvedCount = 0;

while ($row = $res->fetch_assoc()) {
    $depId = (int)$row['id'];
    $mchOrderNo = (string)$row['mch_order_no'];

    $q = watchpay_query_order($settings, $mchOrderNo, 2.5);
    if (!empty($q['paid'])) {
        $app = watchpay_approve_deposit_atomic(
            $conn,
            $mchOrderNo,
            (string)($q['gateway_order_no'] ?? ''),
            (string)($q['utr_ref'] ?? ''),
            'Auto-approved via WatchPay expiry check'
        );
        if (!empty($app['ok']) && empty($app['already_processed'])) {
            $approvedCount++;
        }
        continue;
    }

    $note = 'Expired after 1 hour (unpaid)';
    $stmtFail = $conn->prepare("UPDATE `deposits` SET `status` = 'failed', `admin_note` = ?, `processed_at` = NOW() WHERE `id` = ? AND `status` = 'pending'");
    if ($stmtFail) {
        $stmtFail->bind_param('si', $note, $depId);
        $stmtFail->execute();
        if ($stmtFail->affected_rows === 1) {
            $expiredCount++;
        }
        $stmtFail->close();
    }

    $stmtThev = $conn->prepare("UPDATE `thevani` SET `sthiti` = '2' WHERE `dharavahi` = ? AND `sthiti` = '0'");
    if ($stmtThev) {
        $stmtThev->bind_param('s', $mchOrderNo);
        $stmtThev->execute();
        $stmtThev->close();
    }
}

echo "WatchPay expiry run complete: approved={$approvedCount}, expired={$expiredCount}\n";
