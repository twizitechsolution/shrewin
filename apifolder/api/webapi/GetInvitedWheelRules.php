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
    'data' => [
        'ruleList' => [
            "1. Invite friends to join and complete registration to get free wheel spins.",
            "2. When your accumulated reward reaches the withdrawal limit (₹500), you can cash out directly to your bank account.",
            "3. Each round is valid for 24 hours. The reward will reset if not claimed within the validity period."
        ]
    ],
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceNowTime' => $now
];

echo json_encode($res, JSON_UNESCAPED_SLASHES);
