<?php
require_once __DIR__ . "/_common.php";
$uid = lotteryGetAuthUid();
$balance = 0.0;
if ($uid > 0) {
    $row = $conn->query("SELECT motta FROM shonu_kaichila WHERE balakedara = $uid LIMIT 1")->fetch_assoc();
    if ($row) {
        $balance = floatval($row['motta']);
    }
}
echo json_encode([
    'data' => [
        'balance' => $balance,
    ],
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceTime' => lotteryServiceTimeMs(),
]);
