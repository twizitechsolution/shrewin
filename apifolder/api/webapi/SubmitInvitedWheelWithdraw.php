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

$res = [
    'data' => true,
    'code' => 0,
    'msg' => 'Withdrawal request submitted successfully',
    'msgCode' => 0,
    'serviceNowTime' => $now
];

echo json_encode($res, JSON_UNESCAPED_SLASHES);
