<?php
require_once __DIR__ . "/_common.php";
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['code' => 11, 'msg' => 'Method not allowed', 'msgCode' => 12, 'serviceTime' => lotteryServiceTimeMs()]);
    exit;
}

$uid = lotteryGetAuthUid();
if ($uid <= 0) {
    echo json_encode(['code' => 401, 'msg' => 'Unauthorized', 'msgCode' => 401, 'serviceTime' => lotteryServiceTimeMs()]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) $input = [];

$issueNumber = mysqli_real_escape_string($conn, (string)($input['issueNumber'] ?? ''));
$amount = intval($input['amount'] ?? 0);
$betMultiple = intval($input['betMultiple'] ?? 1);
$betContent = (string)($input['betContent'] ?? '');

if (empty($issueNumber) || $amount <= 0 || $betMultiple < 1 || strpos($betContent, '_') === false) {
    echo json_encode(['code' => 7, 'msg' => 'Param is Invalid', 'msgCode' => 6, 'serviceTime' => lotteryServiceTimeMs()]);
    exit;
}

// Verify active period
$curRow = $conn->query("SELECT atadaaidi FROM gelluonduhogu_moto ORDER BY kramasankhye DESC LIMIT 1")->fetch_assoc();
if (!$curRow || $curRow['atadaaidi'] !== $issueNumber) {
    echo json_encode(['code' => 404, 'msg' => 'The current period is settled', 'msgCode' => 404, 'serviceTime' => lotteryServiceTimeMs()]);
    exit;
}

[$playType, $playBet] = explode('_', $betContent, 2);
$playTypeEsc = mysqli_real_escape_string($conn, $playType);
$playBetEsc = mysqli_real_escape_string($conn, $playBet);

$totalAmount = round($amount * $betMultiple, 2);
$realAmount = round($totalAmount * 0.98, 2);

// Atomic balance deduction
$conn->query("UPDATE shonu_kaichila SET motta = motta - $totalAmount WHERE balakedara = $uid AND motta >= $totalAmount");
if ($conn->affected_rows !== 1) {
    echo json_encode(['code' => 6, 'msg' => 'Insufficient balance', 'msgCode' => 104, 'serviceTime' => lotteryServiceTimeMs()]);
    exit;
}

$orderNo = 'MR' . date('YmdHis') . rand(1000, 9999);
$nowStr = date('Y-m-d H:i:s');
$ins = $conn->query("INSERT INTO bajikattuttate_moto (byabaharkarta, kalaparichaya, prakar, ojana, menge, wettanzahl, ketebida, phalaphala, sesabida, ergebnis, zufallig, tiarikala, order_no)
    VALUES ($uid, '$issueNumber', '$playTypeEsc', '$playBetEsc', $amount, $betMultiple, $totalAmount, 'perte', $realAmount, '', 0.00, '$nowStr', '$orderNo')");

if (!$ins) {
    // Refund if insert fails
    $conn->query("UPDATE shonu_kaichila SET motta = motta + $totalAmount WHERE balakedara = $uid");
    echo json_encode(['code' => 9, 'msg' => 'Bet placement failed', 'msgCode' => 12, 'serviceTime' => lotteryServiceTimeMs()]);
    exit;
}

echo json_encode([
    'data' => null,
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceTime' => lotteryServiceTimeMs(),
]);
