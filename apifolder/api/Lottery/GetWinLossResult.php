<?php
require_once __DIR__ . "/_common.php";
echo json_encode([
    'data' => null,
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceTime' => lotteryServiceTimeMs(),
]);
