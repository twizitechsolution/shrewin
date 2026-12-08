<?php
include_once "../../conn.php";
include_once "../../functions2.php";

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
header('Access-Control-Allow-Credentials: true');
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
header('Access-Control-Allow-Origin: ' . $origin);

date_default_timezone_set("Asia/Kolkata");
$shnunc = date("Y-m-d H:i:s");

$endpoint = isset($_GET['endpoint']) ? $_GET['endpoint'] : '';

// Default successful response
$data = null;

// Specific defaults for known endpoints
if ($endpoint === 'GetInvitedWheelInfo') {
    $data = [
        "isOpenInvitedWheel" => false,
        "isFirstInvitedWheel" => false,
        "userInvitedWheelCount" => 0,
        "userInvitedWheelAmount" => 0.0,
        "invitedWheelTotalPrizeAmount" => 0.0,
        "invitedWheelAmountofcodeAmount" => 0.0,
        "expiredTime" => "",
        "diskDisplayAmount" => [100.0, 25.0, 30.0, 35.0, 40.0, 45.0, 50.0],
        "noWinningRandomAmount" => [0.0, 10.0],
        "lastWheelRecordList" => []
    ];
} elseif ($endpoint === 'GetSafeInfo') {
    $data = [
        "safeAmount" => 0.00,
        "interestRate" => 0.00,
        "yesterdayInterest" => 0.00,
        "totalInterest" => 0.00
    ];
} elseif ($endpoint === 'GetWealthState') {
    $data = [
        "isOpenWealth" => "0"
    ];
} elseif ($endpoint === 'GetBankCardList' || $endpoint === 'GetUserBankCardList') {
    $data = [];
} elseif ($endpoint === 'GetProductList' || $endpoint === 'GetPointsLotteryList' || $endpoint === 'GetActivityList') {
    $data = ["list" => []];
} elseif ($endpoint === 'GetDailyAwardCount') {
    $data = ["count" => 0];
} elseif ($endpoint === 'GetPeriodCardInfo') {
    $data = ["list" => []];
} else {
    $data = [];
}

$res = [
    'data' => $data,
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceNowTime' => $shnunc
];

echo json_encode($res, JSON_UNESCAPED_SLASHES);
?>
