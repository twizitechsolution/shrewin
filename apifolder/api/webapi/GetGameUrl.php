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
    'code' => 11,
    'msg' => 'Method not allowed',
    'msgCode' => 12,
    'serviceNowTime' => date("Y-m-d H:i:s"),
];

function sendResponse($data, $statusCode = 200)
{
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_SLASHES);
    exit;
}

function encryptAES256ECB($data, $key)
{
    $key = str_pad($key, 32, "\0");
    $encryptedData = openssl_encrypt($data, 'AES-256-ECB', $key, OPENSSL_RAW_DATA);
    return base64_encode($encryptedData);
}

function gameApiPost($url, $payload)
{
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_SLASHES));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    curl_close($ch);

    return [
        'httpCode' => $httpCode,
        'response' => $response,
        'error' => $error,
        'json' => json_decode($response, true)
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    sendResponse($res, 405);
}

$shonubody = file_get_contents("php://input");
$shonupost = json_decode($shonubody, true);

if (!is_array($shonupost)) {
    $shonupost = [];
}

$required = ['gameCode', 'vendorCode', 'language', 'random', 'signature', 'timestamp'];

foreach ($required as $field) {
    if (!isset($shonupost[$field])) {
        $res['code'] = 7;
        $res['msg'] = 'Param is Invalid';
        $res['msgCode'] = 6;
        sendResponse($res, 200);
    }
}

$gameCode = (string)$shonupost['gameCode'];
$vendorCode = (string)$shonupost['vendorCode'];
$language = (int)$shonupost['language'];

if (strpos($gameCode, 'MotoRace') === 0) {
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    $bearer = explode(" ", $authHeader);
    $token = $bearer[1] ?? ($bearer[0] ?? '');
    $isHttps = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) ||
        (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    );
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
    $baseOrigin = $scheme . '://' . $host;
    $motoUrl = $baseOrigin . '/?Token=' . urlencode($token) . '&Skin=public5StarPurple&Lang=en';
    sendResponse([
        'code' => 0,
        'msg' => 'Succeed',
        'msgCode' => 0,
        'serviceNowTime' => date("Y-m-d H:i:s"),
        'data' => [
            'url' => $motoUrl,
        ],
    ], 200);
}
$random = (string)$shonupost['random'];
$signature = strtoupper((string)$shonupost['signature']);
$timestampReq = (string)$shonupost['timestamp'];
$returnUrl = (string)($shonupost['returnUrl'] ?? $origin);
$deviceType = isset($shonupost['deviceType']) ? (int)$shonupost['deviceType'] : 3;

/*
IMPORTANT:
Frontend payload uses "deviceType", not "phonetype".
Frontend vendorCode is string "TB_Chess", so it must be quoted in signature JSON.
*/
$signArr = [
    "deviceType" => $deviceType,
    "gameCode" => $gameCode,
    "language" => $language,
    "random" => $random,
    "returnUrl" => $returnUrl,
    "vendorCode" => $vendorCode
];

$shonustr = json_encode($signArr, JSON_UNESCAPED_SLASHES);
$shonusign = strtoupper(md5($shonustr));

if (!hash_equals($shonusign, $signature)) {
    $res['code'] = 5;
    $res['msg'] = 'Wrong signature';
    $res['msgCode'] = 3;
    $res['debug'] = [
        'serverSignString' => $shonustr,
        'serverSignature' => $shonusign,
        'clientSignature' => $signature
    ];
    sendResponse($res, 200);
}

$authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

if (stripos($authHeader, 'Bearer ') !== 0) {
    $res['code'] = 4;
    $res['msg'] = 'No operation permission';
    $res['msgCode'] = 2;
    sendResponse($res, 401);
}

$bearer = explode(" ", $authHeader, 2);
$author = $bearer[1] ?? '';

if ($author === '') {
    $res['code'] = 4;
    $res['msg'] = 'No operation permission';
    $res['msgCode'] = 2;
    sendResponse($res, 401);
}

$is_jwt_valid = is_jwt_valid($author);
$data_auth = json_decode($is_jwt_valid, true);

if (!is_array($data_auth) || ($data_auth['status'] ?? '') !== 'Success') {
    $res['code'] = 4;
    $res['msg'] = 'No operation permission';
    $res['msgCode'] = 2;
    sendResponse($res, 401);
}

$stmt = $conn->prepare("SELECT id, akshinak FROM shonu_subjects WHERE akshinak = ? LIMIT 1");
$stmt->bind_param("s", $author);
$stmt->execute();
$userResult = $stmt->get_result();

if (!$userResult || $userResult->num_rows !== 1) {
    $res['code'] = 4;
    $res['msg'] = 'No operation permission';
    $res['msgCode'] = 2;
    sendResponse($res, 401);
}

$userRow = $userResult->fetch_assoc();
$userName = $userRow['id'];

$stmt = $conn->prepare("SELECT motta FROM shonu_kaichila WHERE balakedara = ? LIMIT 1");
$stmt->bind_param("s", $userName);
$stmt->execute();
$balanceResult = $stmt->get_result();

if (!$balanceResult || $balanceResult->num_rows < 1) {
    $res['code'] = 8;
    $res['msg'] = 'Balance not found for user';
    sendResponse($res, 400);
}

$balanceRow = $balanceResult->fetch_assoc();
$userBalance = (float)($balanceRow['motta'] ?? 0);

$aesKey = "159e231fb0695d87cba931365db82cd4";
$serverUrl = "https://jsgame.live/game/v2";
$agencyUid = "0d1ca0c1026fb6e9fbc20b935cdcb030";
$memberAccount = "h91da6{$userName}Twizitech-260205";

$timestamp = round(microtime(true) * 1000);

$initPayload = [
    'agency_uid' => $agencyUid,
    'member_account' => $memberAccount,
    'timestamp' => $timestamp,
    'credit_amount' => "0",
    'currency_code' => "INR",
    'language' => "en",
    'platform' => (string)$deviceType,
    'home_url' => $returnUrl,
    'transfer_id' => $memberAccount . '_' . bin2hex(random_bytes(3)),
];

$initRequestPayload = [
    'agency_uid' => $agencyUid,
    'timestamp' => $timestamp,
    'payload' => encryptAES256ECB(json_encode($initPayload, JSON_UNESCAPED_SLASHES), $aesKey),
];

$initApi = gameApiPost($serverUrl, $initRequestPayload);

if ($initApi['httpCode'] !== 200 || $initApi['response'] === false || !is_array($initApi['json'])) {
    $res['code'] = 9;
    $res['msg'] = 'Failed to process the initial request';
    $res['error'] = $initApi['error'] ?: 'Unknown error';
    sendResponse($res, 500);
}

$initResponseData = $initApi['json'];

if (($initResponseData['code'] ?? null) !== 0) {
    $res['code'] = $initResponseData['code'] ?? 9;
    $res['msg'] = 'Initial API error: ' . ($initResponseData['msg'] ?? 'Unknown error');
    sendResponse($res, 400);
}

$initAdd = (float)($initResponseData['payload']['after_amount'] ?? 0);

$deductTimestamp = round(microtime(true) * 1000);

$deductPayload = [
    'agency_uid' => $agencyUid,
    'member_account' => $memberAccount,
    'credit_amount' => "-" . $initAdd,
    'currency_code' => "INR",
    'language' => "en",
    'platform' => (string)$deviceType,
    'home_url' => $returnUrl,
    'transfer_id' => $memberAccount . '_' . bin2hex(random_bytes(3)),
    'timestamp' => $deductTimestamp,
];

$deductRequestPayload = [
    'agency_uid' => $agencyUid,
    'timestamp' => $deductTimestamp,
    'payload' => encryptAES256ECB(json_encode($deductPayload, JSON_UNESCAPED_SLASHES), $aesKey),
];

$deductApi = gameApiPost($serverUrl, $deductRequestPayload);

if ($deductApi['httpCode'] !== 200 || $deductApi['response'] === false || !is_array($deductApi['json'])) {
    $res['code'] = 9;
    $res['msg'] = 'Failed to deduct money from the server';
    $res['error'] = $deductApi['error'] ?: 'Unknown error';
    sendResponse($res, 500);
}

$deductResponseData = $deductApi['json'];

if (($deductResponseData['code'] ?? null) !== 0) {
    $res['code'] = $deductResponseData['code'] ?? 9;
    $res['msg'] = 'Deduction API error: ' . ($deductResponseData['msg'] ?? 'Unknown error');
    sendResponse($res, 400);
}

$gameTimestamp = round(microtime(true) * 1000);
$creditAmt = $userBalance + $initAdd;

$gamePayload = [
    'agency_uid' => $agencyUid,
    'member_account' => $memberAccount,
    'game_uid' => $gameCode,
    'timestamp' => $gameTimestamp,
    'credit_amount' => (string)$creditAmt,
    'currency_code' => "INR",
    'language' => "en",
    'platform' => (string)$deviceType,
    'home_url' => $returnUrl,
    'transfer_id' => $memberAccount . '_' . bin2hex(random_bytes(3)),
];

$gameRequestPayload = [
    'agency_uid' => $agencyUid,
    'timestamp' => $gameTimestamp,
    'payload' => encryptAES256ECB(json_encode($gamePayload, JSON_UNESCAPED_SLASHES), $aesKey),
];

$gameApi = gameApiPost($serverUrl, $gameRequestPayload);

if ($gameApi['httpCode'] !== 200 || $gameApi['response'] === false || !is_array($gameApi['json'])) {
    $res['code'] = 9;
    $res['msg'] = 'Failed to connect to the game launch API';
    $res['error'] = $gameApi['error'] ?: 'Unknown error';
    sendResponse($res, 500);
}

$gameResponseData = $gameApi['json'];

if (($gameResponseData['code'] ?? null) !== 0) {
    $res['code'] = $gameResponseData['code'] ?? 9;
    $res['msg'] = 'Game launch error: ' . ($gameResponseData['msg'] ?? 'Unknown error');
    sendResponse($res, 400);
}

$gameLaunchUrl = $gameResponseData['payload']['game_launch_url'] ?? '';

if ($gameLaunchUrl === '') {
    $res['code'] = 9;
    $res['msg'] = 'Game launch URL missing';
    sendResponse($res, 400);
}

$stmt = $conn->prepare("UPDATE shonu_kaichila SET motta = 0 WHERE balakedara = ?");
$stmt->bind_param("s", $userName);
$stmt->execute();

$res['code'] = 0;
$res['msg'] = 'Game launched successfully';
$res['msgCode'] = 0;
$res['data'] = [
    'url' => $gameLaunchUrl,
];

sendResponse($res, 200);
?>