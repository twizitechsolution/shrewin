<?php
require_once __DIR__ . "/_common.php";
$uid = lotteryGetAuthUid();
if ($uid <= 0) {
    echo json_encode(['code' => 401, 'msg' => 'Unauthorized', 'msgCode' => 401, 'serviceTime' => lotteryServiceTimeMs()]);
    exit;
}
echo json_encode([
    'data' => [
        'userId' => $uid,
        'tenantId' => 1101,
        'agentCode' => '110101',
        'sysCurrency' => 'INR',
        'state' => 1,
        'tenantAccount' => (string)$uid,
        'isOpenFollow' => false,
    ],
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceTime' => lotteryServiceTimeMs(),
]);
