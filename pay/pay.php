<?php
require_once __DIR__ . '/db_connection.php';
require_once __DIR__ . '/../includes/watchpay.php';

date_default_timezone_set('Asia/Kolkata');

function wp_render_error(int $httpCode, string $title, string $message): void
{
    http_response_code($httpCode);
    header('Content-Type: text/html; charset=utf-8');
    $t = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $m = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>{$t}</title>
    <style>body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#0f172a;color:#f8fafc;font-family:system-ui,-apple-system,sans-serif;padding:20px;}
    .card{max-width:420px;width:100%;background:#1e293b;border:1px solid rgba(255,255,255,.1);border-radius:16px;padding:28px;text-align:center;}
    h2{margin:0 0 10px;color:#f87171;font-size:20px;}p{margin:0 0 20px;color:#cbd5e1;font-size:14px;line-height:1.5;}
    a.btn{display:inline-block;padding:10px 20px;border-radius:10px;background:#6366f1;color:#fff;text-decoration:none;font-weight:600;font-size:14px;}</style></head>
    <body><div class='card'><h2>{$t}</h2><p>{$m}</p><a class='btn' href='/#/wallet/Recharge'>Back to Recharge</a></div></body></html>";
    exit;
}

$rawAmount = $_REQUEST['amount'] ?? '';
$rawUid    = $_REQUEST['uid'] ?? '';
$rawTyid   = $_REQUEST['tyid'] ?? '101';

if ($rawUid === '' || !ctype_digit((string)$rawUid) || !is_numeric($rawAmount) || (float)$rawAmount <= 0) {
    wp_render_error(400, 'Invalid Request', 'Invalid user ID or recharge amount.');
}

$res = watchpay_create_order($conn, (int)$rawUid, (float)$rawAmount, (int)$rawTyid);
if (!$res['ok']) {
    wp_render_error((int)$res['http_code'], (string)$res['title'], (string)$res['error']);
}

header('Location: ' . $res['pay_info']);
exit;
