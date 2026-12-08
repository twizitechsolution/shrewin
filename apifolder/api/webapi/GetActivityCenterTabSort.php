<?php
header('Content-Type: application/json; charset=utf-8');
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '*';
header('Access-Control-Allow-Origin: ' . $origin);
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
header('Access-Control-Allow-Credentials: true');
date_default_timezone_set('Asia/Kolkata');
echo json_encode([
    'data' => [
        ['tabKey' => 'GiftPack', 'tabSort' => 100],
        ['tabKey' => 'DailyTask', 'tabSort' => 95],
        ['tabKey' => 'WeeklyTask', 'tabSort' => 90],
        ['tabKey' => 'WeekCard', 'tabSort' => 85],
        ['tabKey' => 'MonthCard', 'tabSort' => 80],
    ],
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceNowTime' => date('Y-m-d H:i:s'),
]);
