<?php
require_once __DIR__ . "/_common.php";
echo json_encode([
    'data' => '<p>Select 1st, 2nd, or 3rd place bike number (1-10) for 9.8X payout, or Odd/Even and Big(6-10)/Small(1-5) for 2X payout.</p>',
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceTime' => lotteryServiceTimeMs(),
]);
