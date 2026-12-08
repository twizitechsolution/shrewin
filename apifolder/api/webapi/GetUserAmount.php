<?php
include "../../conn.php";
include "../../functions2.php";

header('Content-Type: application/json; charset=utf-8');
header('Strict-Transport-Security: max-age=31536000');
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
header('Access-Control-Allow-Credentials: true');

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
header('Access-Control-Allow-Origin: ' . $origin);
header('Vary: Origin');

date_default_timezone_set("Asia/Kolkata");

$res = [
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceNowTime' => date("Y-m-d H:i:s"),
    'data' => [
        'new_balance' => 0.00
    ]
];

function sendResponse($data, $statusCode = 200)
{
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    sendResponse($res, 200);
}

$bearer = isset($_SERVER['HTTP_AUTHORIZATION']) ? explode(" ", $_SERVER['HTTP_AUTHORIZATION']) : [];
$author = isset($bearer[1]) ? $bearer[1] : (isset($bearer[0]) ? $bearer[0] : '');

$userName = 0;
if (!empty($author)) {
    $is_jwt_valid = is_jwt_valid($author);
    $data_auth = json_decode($is_jwt_valid, true);
    if (isset($data_auth['status']) && $data_auth['status'] === 'Success' && isset($data_auth['payload']['id'])) {
        $userName = intval($data_auth['payload']['id']);
    } else {
        $stmt = $conn->prepare("SELECT id FROM shonu_subjects WHERE akshinak = ? LIMIT 1");
        $stmt->bind_param("s", $author);
        $stmt->execute();
        $sesresult = $stmt->get_result();
        if ($sesresult && $srow = $sesresult->fetch_assoc()) {
            $userName = intval($srow['id']);
        }
    }
}

if ($userName <= 0) {
    sendResponse($res, 200);
}

$stmt = $conn->prepare("SELECT motta FROM shonu_kaichila WHERE balakedara = ? LIMIT 1");
$stmt->bind_param("s", $userName);
$stmt->execute();
$balanceResult = $stmt->get_result();
$curBalance = 0.00;
if ($balanceResult && $balanceRow = $balanceResult->fetch_assoc()) {
    $curBalance = floatval($balanceRow['motta']);
}

$res['data'] = [
    'new_balance' => $curBalance
];
sendResponse($res, 200);
?>