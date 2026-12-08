<?php
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
date_default_timezone_set('Asia/Kolkata');

$timestamp = date('Y-m-d H:i:s');
include 'db_connection.php';

// 1. Read raw input
$data = file_get_contents('php://input');
file_put_contents('debug_log_new.txt', "Raw Input: $data\n", FILE_APPEND);

// 2. Parse raw input as URL-encoded form data
parse_str($data, $decodedData);
file_put_contents('debug_log_new.txt', print_r($decodedData, true), FILE_APPEND);

// 3. Extract and validate required parameters
$mchId          = $decodedData['mchId'] ?? null;
$orderNo        = $decodedData['mchOrderNo'] ?? null;
$amount         = $decodedData['amount'] ?? null;
$orderDate      = $decodedData['orderDate'] ?? null;
$mchOrderNo     = $decodedData['mchOrderNo'] ?? null;
$returncode     = $decodedData['tradeResult'] ?? null;

if (!$mchId || !$orderNo || !$amount || !$returncode) {
    file_put_contents('debug_log.txt', "Missing required keys in input\n", FILE_APPEND);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
    exit();
}

// 4. Validate mchId & Gateway Signature
if ($mchId !== "100333155") {
    file_put_contents('debug_log.txt', "Invalid mchId: $mchId\n", FILE_APPEND);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
    exit();
}

$merchantKey = "4865933107d84c31b003957e6a24fddc";
$receivedSign = strtolower((string)($decodedData['sign'] ?? ''));
$signParams = $decodedData;
unset($signParams['sign'], $signParams['signType']);
ksort($signParams);
$signParts = [];
foreach ($signParams as $k => $v) {
    if ($v !== '' && $v !== null) {
        $signParts[] = "$k=$v";
    }
}
$expectedSign = md5(implode('&', $signParts) . "&key=" . $merchantKey);
if (empty($receivedSign) || !hash_equals($expectedSign, $receivedSign)) {
    file_put_contents('debug_log.txt', "Invalid signature for orderNo: $orderNo\n", FILE_APPEND);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Invalid signature']);
    exit();
}

file_put_contents('debug_log.txt', "[$timestamp] Received Callback - orderNo: $orderNo, returncode: $returncode, mchId: $mchId\n", FILE_APPEND);

// 5. Process in DB
$conn->begin_transaction();

try {
    $status = ($returncode == '1') ? '1' : '2';

    $checkStatusSql = "SELECT sthiti FROM thevani WHERE dharavahi = '$orderNo'";
    $result = $conn->query($checkStatusSql);

    if ($result && $result->num_rows > 0) {
        $currentStatus = $result->fetch_assoc()['sthiti'];
        if ($currentStatus === '1') {
            file_put_contents('notify_log.txt', "[$timestamp] Duplicate callback ignored for orderNo: $orderNo\n", FILE_APPEND);
            exit();
        }
    }

    $updateTransactionSql = "UPDATE thevani SET sthiti = '$status', dinankavannuracisi = NOW() WHERE dharavahi = '$orderNo'";
    if (!$conn->query($updateTransactionSql)) {
        throw new Exception("Failed to update transaction record: " . $conn->error);
    }

    if ($status == '1') {
        $selectTransactionSql = "SELECT balakedara, motta FROM thevani WHERE dharavahi = '$orderNo'";
        $result = $conn->query($selectTransactionSql);
        if (!$result || $result->num_rows === 0) {
            throw new Exception("Transaction not found or fetch failed: " . $conn->error);
        }

        $transaction = $result->fetch_assoc();
        $userId = $transaction['balakedara'];
        $amount = $transaction['motta'];

        $updateBalanceSql = "UPDATE shonu_kaichila SET motta = motta + $amount WHERE balakedara = $userId";
        if (!$conn->query($updateBalanceSql)) {
            throw new Exception("Failed to update user balance: " . $conn->error);
        }
    }

    $conn->commit();
    file_put_contents('notify_log.txt', "Payment status updated for orderNo: $orderNo to status: $status\n", FILE_APPEND);
    echo json_encode(['status' => 'success']);
    exit();

} catch (Exception $e) {
    $conn->rollback();
    file_put_contents('notify_log.txt', "Error processing payment for orderNo: $orderNo - " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode(['status' => 'error', 'message' => 'Internal server error']);
    exit();
}

$conn->close();
