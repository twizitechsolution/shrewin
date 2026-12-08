<?php
include "../../conn.php";
include "../../functions2.php";
header('Content-Type: application/json; charset=utf-8');
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '*';
header('Access-Control-Allow-Origin: ' . $origin);
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
header('Access-Control-Allow-Credentials: true');
date_default_timezone_set('Asia/Kolkata');
$shnunc = date('Y-m-d H:i:s');

$inviteCount = 0;
$effectiveCount = 0;
$totalBonus = 0;
$owncode = '';

$authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
$bearer = explode(" ", $authHeader);
$author = $bearer[1] ?? ($bearer[0] ?? '');
if (!empty($author)) {
    $is_jwt_valid = is_jwt_valid($author);
    $data_auth = json_decode($is_jwt_valid, 1);
    if (($data_auth['status'] ?? '') === 'Success' && isset($data_auth['payload']['id'])) {
        $uid = intval($data_auth['payload']['id']);
        $uRow = $conn->query("SELECT owncode FROM shonu_subjects WHERE id = $uid")->fetch_assoc();
        if ($uRow && !empty($uRow['owncode'])) {
            $owncode = $uRow['owncode'];
            $own = mysqli_real_escape_string($conn, $owncode);
            $cRes = $conn->query("SELECT COUNT(*) AS cnt FROM shonu_subjects WHERE code = '$own'")->fetch_assoc();
            $inviteCount = intval($cRes['cnt'] ?? 0);
        }
    }
}

echo json_encode([
    'data' => [
        'configAmount' => 388,
        'totalAmount' => $totalBonus,
        'invitationCode' => $owncode,
        'numberOfInvitations' => $inviteCount,
        'effectiveQuantity' => $effectiveCount,
        'days' => 30,
        'items' => [
            ['type' => 1, 'rechargeAmount' => 200, 'rewardAmount' => 38],
            ['type' => 1, 'rechargeAmount' => 500, 'rewardAmount' => 68],
            ['type' => 1, 'rechargeAmount' => 1000, 'rewardAmount' => 118],
            ['type' => 1, 'rechargeAmount' => 2000, 'rewardAmount' => 208],
            ['type' => 1, 'rechargeAmount' => 5000, 'rewardAmount' => 388],
        ],
    ],
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceNowTime' => $shnunc,
]);
