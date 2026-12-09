<?php
include "../../conn.php";
include "../../functions2.php";
require_once __DIR__ . "/../../../includes/watchpay.php";

header('Content-Type: application/json; charset=utf-8');
header('Strict-Transport-Security: max-age=31536000');
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
header('Access-Control-Allow-Credentials: true');

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '') {
    header('Access-Control-Allow-Origin: ' . $origin);
}
header('Vary: Origin');

date_default_timezone_set("Asia/Kolkata");

function sendJson($data, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_SLASHES);
    exit;
}

$now = date("Y-m-d H:i:s");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    sendJson(['code' => 0], 200);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJson(['code' => 11, 'msg' => 'Method not allowed', 'msgCode' => 12, 'serviceNowTime' => $now], 405);
}

$authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
if (stripos($authHeader, 'Bearer ') !== 0) {
    sendJson(['code' => 4, 'msg' => 'No operation permission', 'msgCode' => 2, 'serviceNowTime' => $now], 401);
}
$author = trim(substr($authHeader, 7));
if ($author === '') {
    sendJson(['code' => 4, 'msg' => 'No operation permission', 'msgCode' => 2, 'serviceNowTime' => $now], 401);
}

$dataAuth = json_decode(is_jwt_valid($author), true);
if (!is_array($dataAuth) || ($dataAuth['status'] ?? '') !== 'Success') {
    sendJson(['code' => 4, 'msg' => 'No operation permission', 'msgCode' => 2, 'serviceNowTime' => $now], 401);
}

$stmt = $conn->prepare("SELECT id FROM shonu_subjects WHERE akshinak = ? LIMIT 1");
$stmt->bind_param("s", $author);
$stmt->execute();
$userRow = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$userRow) {
    sendJson(['code' => 4, 'msg' => 'No operation permission', 'msgCode' => 2, 'serviceNowTime' => $now], 401);
}

$userId = (int)$userRow['id'];
$post = json_decode(file_get_contents("php://input"), true);
if (!is_array($post)) {
    $post = [];
}

$amount = (float)($post['amount'] ?? 0);
$payId  = (int)($post['payId'] ?? $post['payTypeId'] ?? 101);

if ($amount <= 0) {
    sendJson(['code' => 7, 'msg' => 'Please enter a valid recharge amount', 'msgCode' => 6, 'serviceNowTime' => $now], 200);
}

$orderRes = watchpay_create_order($conn, $userId, $amount, $payId);
if (!$orderRes['ok']) {
    $http = ((int)$orderRes['http_code'] === 429) ? 429 : 200;
    sendJson([
        'code'           => 1,
        'msg'            => $orderRes['error'],
        'msgCode'        => ((int)$orderRes['http_code'] === 429) ? 429 : 1,
        'serviceNowTime' => $now,
    ], $http);
}

sendJson([
    'code'           => 0,
    'msg'            => 'Succeed',
    'msgCode'        => 0,
    'serviceNowTime' => $now,
    'data'           => [
        'redirectUrl'  => $orderRes['pay_info'],
        'submitUrl'    => $orderRes['pay_info'],
        'orderNumber'  => $orderRes['mch_order_no'],
        'scanCodePay'  => false,
    ],
], 200);
