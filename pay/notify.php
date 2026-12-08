<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db_connection.php';

$data = file_get_contents('php://input');
date_default_timezone_set('Asia/Kolkata'); // Set timezone to Asia/Kolkata

$timestamp = date('Y-m-d H:i:s'); // Current time
file_put_contents('debug_log.txt', "[$timestamp] Raw Input: $data\n", FILE_APPEND);
$decodedData = json_decode($data, true);

if ($decodedData === null) {
    file_put_contents('debug_log.txt', "JSON Decode Error: " . json_last_error_msg() . "\n", FILE_APPEND);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON input']);
    exit();
}

if (!isset($decodedData['orderNo'], $decodedData['returncode'], $decodedData['transactionNo'])) {
    file_put_contents('debug_log.txt', "Missing required keys in input\n", FILE_APPEND);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
    exit();
}

$orderNo = $conn->real_escape_string($decodedData['orderNo']);
$returncode = $conn->real_escape_string($decodedData['returncode']);
$transactionNo = $conn->real_escape_string($decodedData['transactionNo']);

file_put_contents('debug_log.txt', "Received Callback - orderNo: $orderNo, returncode: $returncode, transactionNo: $transactionNo\n", FILE_APPEND);

if (!is_numeric($returncode)) {
    file_put_contents('notify_log.txt', "Invalid returncode for orderNo: $orderNo\n", FILE_APPEND);
    exit();
}

$conn->begin_transaction();

try {
    // First, select all transaction details for the given orderNo
    $selectTransactionSql = "SELECT * FROM thevani WHERE dharavahi = ?";
    $stmt = $conn->prepare($selectTransactionSql);
    $stmt->bind_param("s", $orderNo);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the transaction data was fetched correctly
    if ($result->num_rows > 0) {
        $transaction = $result->fetch_assoc();  // Fetch the row

        $userId = $transaction['balakedara'];
        $amount = $transaction['motta'];
        $status = ($returncode === '00') ? '1' : '2';

        // Update transaction status
        $updateTransactionSql = "UPDATE thevani SET sthiti = ?, dharavahi = ?, dinankavannuracisi = NOW() WHERE dharavahi = ?";
        $stmt = $conn->prepare($updateTransactionSql);
        $stmt->bind_param("sss", $status, $transactionNo, $orderNo);
        $stmt->execute();

        // Update user balance if transaction is successful
        if ($status === '1') {
            $updateBalanceSql = "UPDATE shonu_kaichila SET motta = motta + ? WHERE balakedara = ?";
            $stmt = $conn->prepare($updateBalanceSql);
            $stmt->bind_param("di", $amount, $userId);
            $stmt->execute();

            // If balance is updated successfully
            if ($stmt->affected_rows > 0) {
                file_put_contents('notify_log.txt', "[$timestamp] User balance updated for userId: $userId, Amount: $amount\n", FILE_APPEND);
            } else {
                file_put_contents('notify_log.txt', "[$timestamp] Failed to update user balance for userId: $userId\n", FILE_APPEND);
            }
        }

        // If the transaction update was successful
        file_put_contents('notify_log.txt', "Payment status updated for orderNo: $orderNo to status: $status\n", FILE_APPEND);

    } else {
        file_put_contents('notify_log.txt', " [$timestamp] Transaction record not found for orderNo: $orderNo\n", FILE_APPEND);
    }

    // Commit transaction if everything is successful
    $conn->commit();
    echo json_encode(['status' => 'success']);
} catch (Exception $e) {
    // Rollback transaction in case of an error
    $conn->rollback();
    file_put_contents('notify_log.txt', "Error occurred: " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode(['status' => 'error', 'message' => 'Transaction failed']);
}

$conn->close();

?>
