<?php
/**
 * WatchPay Async Webhook Handler (/api/watchpay_notify.php)
 */
ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
date_default_timezone_set('Asia/Kolkata');

require_once __DIR__ . '/../pay/db_connection.php';
require_once __DIR__ . '/../includes/watchpay.php';

if (!is_dir(__DIR__ . '/../pay/logs')) {
    @mkdir(__DIR__ . '/../pay/logs', 0755, true);
}

function wp_notify_log(string $msg): void
{
    @file_put_contents(
        __DIR__ . '/../pay/logs/watchpay_notify_' . date('Y-m-d') . '.log',
        date('Y-m-d H:i:s') . ' - ' . $msg . PHP_EOL,
        FILE_APPEND
    );
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'method not allowed';
    exit;
}

$rawBody = file_get_contents('php://input');
$params = $_POST;
if (empty($params) && $rawBody !== '') {
    $jsonDecoded = json_decode($rawBody, true);
    if (is_array($jsonDecoded)) {
        $params = $jsonDecoded;
    } else {
        parse_str($rawBody, $parsed);
        if (is_array($parsed)) {
            $params = $parsed;
        }
    }
}

wp_notify_log('Webhook received: ' . json_encode($params, JSON_UNESCAPED_SLASHES));

watchpay_ensure_tables($conn);
$settings = watchpay_get_settings($conn);
$payinKey = $settings['watchpay_payin_key'];

if ($payinKey === '' || !is_array($params) || !watchpay_verify($params, $payinKey)) {
    wp_notify_log('Invalid sign on webhook');
    http_response_code(400);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'invalid sign';
    exit;
}

$mchOrderNo = trim((string)($params['mchOrderNo'] ?? $params['mch_order_no'] ?? ''));
$tradeResult = (string)($params['tradeResult'] ?? '');
$gatewayOrderNo = trim((string)($params['orderNo'] ?? $params['tradeNo'] ?? ''));
$utrRef = trim((string)($params['utr'] ?? $params['merTransferId'] ?? $gatewayOrderNo));

if ($mchOrderNo === '') {
    http_response_code(400);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'missing order';
    exit;
}

$stmtLookup = $conn->prepare("SELECT id, status, amount FROM `deposits` WHERE `mch_order_no` = ? LIMIT 1");
$stmtLookup->bind_param('s', $mchOrderNo);
$stmtLookup->execute();
$depRow = $stmtLookup->get_result()->fetch_assoc();
$stmtLookup->close();

if (!$depRow) {
    wp_notify_log("Order not found: {$mchOrderNo}");
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'order not found';
    exit;
}

if ($tradeResult === '1') {
    if ($depRow['status'] === 'pending') {
        $res = watchpay_approve_deposit_atomic($conn, $mchOrderNo, $gatewayOrderNo, $utrRef, 'Auto-approved via WatchPay');
        wp_notify_log("Approve result for {$mchOrderNo}: " . json_encode($res));
        if (!$res['ok']) {
            http_response_code(500);
            header('Content-Type: text/plain; charset=utf-8');
            echo 'error';
            exit;
        }
    }
} elseif (in_array($tradeResult, ['2', '3'], true) && $depRow['status'] === 'pending') {
    $note = 'Failed via WatchPay webhook (tradeResult=' . $tradeResult . ')';
    $stmtFail = $conn->prepare("UPDATE `deposits` SET `status` = 'failed', `gateway_order_no` = COALESCE(NULLIF(?, ''), `gateway_order_no`), `admin_note` = ?, `processed_at` = NOW() WHERE `id` = ? AND `status` = 'pending'");
    $depId = (int)$depRow['id'];
    $stmtFail->bind_param('ssi', $gatewayOrderNo, $note, $depId);
    $stmtFail->execute();
    $stmtFail->close();

    $stmtThev = $conn->prepare("UPDATE `thevani` SET `sthiti` = '2' WHERE `dharavahi` = ? AND `sthiti` = '0'");
    if ($stmtThev) {
        $stmtThev->bind_param('s', $mchOrderNo);
        $stmtThev->execute();
        $stmtThev->close();
    }
}

http_response_code(200);
header('Content-Type: text/plain; charset=utf-8');
echo 'success';
exit;
