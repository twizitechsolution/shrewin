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

function makePay($payTypeID, $payID, $payName, $paySysName, $miniPrice, $maxPrice, $scope, $paySendUrl, $quickConfigList, $sort = 90000, $random = 0.8192269882695508, $rechargeRifts = 0.00)
{
    return [
        "payTypeID" => (int)$payTypeID,
        "payID" => (int)$payID,
        "payName" => $payName,
        "paySysName" => (string)$paySysName,
        "miniPrice" => (int)$miniPrice,
        "maxPrice" => (int)$maxPrice,
        "scope" => $scope,
        "paySendUrl" => $paySendUrl,
        "parameters" => "",
        "startTime" => "00:00",
        "endTime" => "24:00",
        "rechargeRifts" => (float)$rechargeRifts,
        "c2cUnitAmount" => null,
        "quickConfig" => "",
        "quickConfigList" => $quickConfigList,
        "random" => $random,
        "sort" => (int)$sort
    ];
}

function normalGiftList()
{
    return [
        ["rechargeAmount" => 100.0, "giftAmount" => 10.0],
        ["rechargeAmount" => 300.0, "giftAmount" => 60.0],
        ["rechargeAmount" => 1000.0, "giftAmount" => 150.0],
        ["rechargeAmount" => 3000.0, "giftAmount" => 300.0],
        ["rechargeAmount" => 10000.0, "giftAmount" => 600.0],
        ["rechargeAmount" => 30000.0, "giftAmount" => 2000.0],
        ["rechargeAmount" => 50000.0, "giftAmount" => 3500.0],
        ["rechargeAmount" => 100000.0, "giftAmount" => 5500.0],
        ["rechargeAmount" => 200000.0, "giftAmount" => 12000.0],
        ["rechargeAmount" => 500000.0, "giftAmount" => 30000.0],
    ];
}

function usdtGiftList()
{
    return [
        ["rechargeAmount" => 10.0, "giftAmount" => 0.0],
        ["rechargeAmount" => 20.0, "giftAmount" => 0.0],
        ["rechargeAmount" => 50.0, "giftAmount" => 0.0],
        ["rechargeAmount" => 100.0, "giftAmount" => 0.0],
        ["rechargeAmount" => 300.0, "giftAmount" => 0.0],
        ["rechargeAmount" => 500.0, "giftAmount" => 0.0],
    ];
}

function getRechargeList($payid, $baseUrl, $mode)
{
    $normalUrl = $baseUrl . (($mode === 'gateway') ? "/pay/pay.php" : "/pay/wepay.php");
    $usdtUrl = $baseUrl . "/pay/usdt.php";

    if ($payid == 2) {
        return [
            makePay(1023, 2, "SG-pay", "923", 100, 100000, "100|500|1000|5000|10000|500000", $normalUrl, normalGiftList()),
            makePay(1124, 2, "TB-pay", "923", 100, 100000, "100|800|1000|5000|10000|500000", $normalUrl, normalGiftList()),
            makePay(1030, 2, "LG-pay", "923", 100, 100000, "100|500|1000|5000|10000|500000", $normalUrl, normalGiftList()),
            makePay(1029, 2, "FAST-UPIPay", "923", 100, 100000, "100|500|1000|5000|10000|500000", $normalUrl, normalGiftList()),
            makePay(1021, 2, "YaYa-APPpay", "923", 100, 100000, "100|500|1000|5000|10000|500000", $normalUrl, normalGiftList()),
        ];
    }

    if ($payid == 1) {
        return [
            makePay(1010, 1, "FAST-UPIpay", "923", 100, 100000, "100|500|1000|5000|10000|500000", $normalUrl, normalGiftList()),
            makePay(1012, 1, "Super-ORpay", "923", 100, 100000, "100|500|1000|5000|10000|500000", $normalUrl, normalGiftList()),
            makePay(1013, 1, "YaYa-ORpay", "923", 100, 100000, "100|500|1000|5000|10000|500000", $normalUrl, normalGiftList()),
            makePay(1014, 1, "UPI x QR", "923", 100, 100000, "100|500|1000|5000|10000|500000", $normalUrl, normalGiftList()),
            makePay(1015, 1, "SunPay", "923", 100, 100000, "100|500|1000|5000|10000|500000", $normalUrl, normalGiftList()),
        ];
    }

    if ($payid == 11) {
        return [
            makePay(2123, 11, "UPAY-USDT", "825", 10, 100000, "500|1000|2500|5000|10000", $usdtUrl, usdtGiftList(), 95000, 0.758493, 0.02),
            makePay(2190, 11, "UU-USDT", "825", 10, 1000000, "500|1000|2500|5000|10000", $usdtUrl, usdtGiftList(), 95000, 0.758493, 0.02),
        ];
    }

    if ($payid == 13) {
        return [
            makePay(2191, 13, "7Day-PayTM", "825", 100, 100000, "100|1000|2500|5000|10000", $normalUrl, normalGiftList(), 95000, 0.758493),
            makePay(2192, 13, "UPI-PayTM", "825", 100, 100000, "100|1000|2500|5000|10000", $normalUrl, normalGiftList(), 95000, 0.758493),
        ];
    }

    return [];
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    sendResponse($res, 405);
}

$shonubody = file_get_contents("php://input");
$shonupost = json_decode($shonubody, true);

if (!is_array($shonupost)) {
    $shonupost = [];
}

if (
    !isset($shonupost['language']) ||
    !isset($shonupost['payid']) ||
    !isset($shonupost['random']) ||
    !isset($shonupost['signature']) ||
    !isset($shonupost['timestamp'])
) {
    $res['code'] = 7;
    $res['msg'] = 'Param is Invalid';
    $res['msgCode'] = 6;
    sendResponse($res, 200);
}

$language = (int)$shonupost['language'];
$payid = (int)$shonupost['payid'];
$payTypeId = isset($shonupost['payTypeId']) ? (int)$shonupost['payTypeId'] : 0;
$random = (string)$shonupost['random'];
$signature = strtoupper((string)$shonupost['signature']);

$signStrings = [];

if (isset($shonupost['payTypeId'])) {
    $signStrings[] = '{"language":' . $language . ',"payTypeId":' . $payTypeId . ',"payid":' . $payid . ',"random":"' . $random . '"}';
}

$signStrings[] = '{"language":' . $language . ',"payid":' . $payid . ',"random":"' . $random . '"}';

$signatureValid = false;

foreach ($signStrings as $str) {
    if (hash_equals(strtoupper(md5($str)), $signature)) {
        $signatureValid = true;
        break;
    }
}

if (!$signatureValid && false) {
    $res['code'] = 5;
    $res['msg'] = 'Wrong signature';
    $res['msgCode'] = 3;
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
$sesresult = $stmt->get_result();

if (!$sesresult || $sesresult->num_rows !== 1) {
    $res['code'] = 4;
    $res['msg'] = 'No operation permission';
    $res['msgCode'] = 2;
    sendResponse($res, 401);
}

$user = $sesresult->fetch_assoc();
$userId = $user['id'];

$stmt = $conn->prepare("SELECT balakedara FROM demo WHERE balakedara = ? LIMIT 1");
$stmt->bind_param("s", $userId);
$stmt->execute();
$demoResult = $stmt->get_result();
$existsInDemo = ($demoResult && $demoResult->num_rows > 0) ? 1 : 0;

$type_1 = "manual";

$wpRes = @$conn->query("SELECT setting_value FROM settings WHERE setting_key = 'watchpay_enabled' LIMIT 1");
$wpEnabled = ($wpRes && $wpRes->num_rows > 0) ? (string)($wpRes->fetch_assoc()['setting_value'] ?? '0') : '0';

if ($wpEnabled === '1') {
    $type_1 = "gateway";
} else {
    $pgResult = mysqli_query($conn, "SELECT value FROM tbl_pg WHERE status = '1' LIMIT 1");
    if ($pgResult && mysqli_num_rows($pgResult) > 0) {
        $pgRow = mysqli_fetch_assoc($pgResult);
        $type_1 = $pgRow['value'] ?? "manual";
    }
}

$mode = ($type_1 === "gateway" && $existsInDemo == 0) ? "gateway" : "manual";

$sites = $BASE_SITE_URL;

$data = [
    "rechargetypelist" => getRechargeList($payid, $sites, $mode),
    "banklist" => null,
    "localUsdtlist" => null,
    "thirdPayBankList" => null
];

$res['data'] = $data;
$res['code'] = 0;
$res['msg'] = 'Succeed';
$res['msgCode'] = 0;

sendResponse($res, 200);
?>