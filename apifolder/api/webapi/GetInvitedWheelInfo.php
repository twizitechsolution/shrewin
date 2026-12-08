<?php
include "../../conn.php";

header('Content-Type: application/json; charset=utf-8');
header('Strict-Transport-Security: max-age=31536000');
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
header('Access-Control-Allow-Credentials: true');
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
header('Access-Control-Allow-Origin: ' . $origin);

date_default_timezone_set("Asia/Kolkata");
$now = date("Y-m-d H:i:s");
$expired = date("Y-m-d H:i:s", strtotime("+24 hours"));

$data = [
    'invitedWheelTotalPrizeAmount' => 500,
    'userInvitedWheelAmount' => 485.50,
    'isFirstInvitedWheel' => true,
    'diskDisplayAmount' => [100, 50, 20, 10, 5, 2],
    'noWinningRandomAmount' => [1, 5, 10, 20],
    'expiredTime' => $expired,
    'remainSpinCount' => 3,
    'lastWheelRecordList' => [
        ['userName' => '9177****8809', 'amount' => 500, 'time' => date('H:i:s', strtotime('-5 minutes'))],
        ['userName' => '9198****1234', 'amount' => 500, 'time' => date('H:i:s', strtotime('-12 minutes'))],
        ['userName' => '9188****5678', 'amount' => 500, 'time' => date('H:i:s', strtotime('-25 minutes'))],
        ['userName' => '9191****9988', 'amount' => 500, 'time' => date('H:i:s', strtotime('-38 minutes'))]
    ]
];

$res = [
    'data' => $data,
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceNowTime' => $now
];

echo json_encode($res, JSON_UNESCAPED_SLASHES);
