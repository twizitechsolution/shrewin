<?php
include("db_connection.php");
date_default_timezone_set("Asia/Kolkata");
// Create log directory if it doesn't exist
if (!file_exists('logs')) {
    mkdir('logs', 0755, true);
}

// Logging function
function log_message($message) {
    $logEntry = date('Y-m-d H:i:s') . " - " . $message . PHP_EOL;
    file_put_contents('logs/gateway_withdrawal_' . date('Y-m-d') . '.log', $logEntry, FILE_APPEND);
}

// Log all POST data
log_message("RAW POST DATA: " . print_r($_POST, true));

// Required fields
$requiredFields = ['tradeNo', 'merTransferId', 'tradeResult', 'merNo'];
$missingFields = array_diff($requiredFields, array_keys($_POST));
if (!empty($missingFields)) {
    http_response_code(400);
    log_message("MISSING REQUIRED FIELDS: " . implode(', ', $missingFields));
    die(json_encode(['status' => 'error', 'message' => 'Missing required fields']));
}

// Validate member code
$memberCode = "100333155";
if ($_POST['merNo'] !== $memberCode) {
    http_response_code(403);
    log_message("INVALID MEMBER CODE: {$_POST['memberCode']} (Expected: $memberCode)");
    die(json_encode(['status' => 'error', 'message' => 'Invalid member code']));
}

// Extract main fields
$orderNo       = $_POST['tradeNo'];
$transactionNo = $_POST['merTransferId'];
$returncode    = $_POST['tradeResult'];

log_message("PROCESSING STARTED");
log_message("Order No: $orderNo");
log_message("Transaction No: $transactionNo");
log_message("Return Code: $returncode");

try {
    $query = "SELECT * FROM hintegedukolli WHERE dharavahi = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $transactionNo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        log_message("No rows found with dharavahi = $transactionNo");
    } else {
        $row = $result->fetch_assoc();
        $balakedara = $row['balakedara'];
        $amount     = $row['motta'];
        $condition  = $row['sthiti'];
        log_message("Balakedara value: " . $balakedara);
    }

    // Status mapping
    $statusMap = [
        '1' => ['sthiti' => 1, 'tike' => 'Completed', 'remark' => 'Payment Completed!'],
        '4' => ['sthiti' => 0, 'tike' => 'Applied', 'remark' => 'Payment processed with our partner Bank. Please Wait'],
        '2' => ['sthiti' => 2, 'tike' => 'Rejected', 'remark' => 'Payment Failed try Again'],
        '3' => ['sthiti' => 2, 'tike' => 'Rejected', 'remark' => 'Transfer Rejected']
    ];

    if (!isset($statusMap[$returncode])) {
        log_message("INVALID RETURN CODE: $returncode");
    }

    $status = $statusMap[$returncode];

    $updateSql = "UPDATE hintegedukolli 
                  SET sthiti = ?, 
                      tike = ?, 
                      remarks = ? 
                  WHERE dharavahi = ?";
    $stmt = $conn->prepare($updateSql);

    if (!$stmt) {
        log_message("ERROR: Prepare failed - " . $conn->error);
        die("Prepare failed: " . $conn->error);
    }

    log_message("DEBUG: sthiti=" . $status['sthiti']);
    log_message("DEBUG: tike=" . $status['tike']);
    log_message("DEBUG: remarks=" . $status['remark']);
    log_message("DEBUG: transactionNo=" . $transactionNo);

    $stmt->bind_param("isss", 
        $status['sthiti'], 
        $status['tike'], 
        $status['remark'], 
        $transactionNo
    );

    if (!$stmt->execute()) {
        log_message("UPDATE FAILED: " . $stmt->error);
        die("Execute failed: " . $stmt->error);
    }

    $affectedRows = $stmt->affected_rows;
    if ($affectedRows === 0) {
        log_message("NO RECORDS UPDATED: Check if transactionNo exists in dharavahi column");
    } else {
        log_message("UPDATE SUCCESS: $affectedRows rows updated.");
    }

    if ($status['sthiti'] == 2 && $condition == 0) {
        log_message("Attempted to update balance::::----");

        $query = "SELECT motta FROM shonu_kaichila WHERE balakedara = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $balakedara);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if (!$row) {
            log_message("No record found for balakedara: $balakedara");
        } else {
            $balance = $row['motta'];
            $new_balance = $balance + $amount;

            $stmt->close();

            $backupSql2 = "UPDATE shonu_kaichila SET motta = ? WHERE balakedara = ?";
            $stmt2 = $conn->prepare($backupSql2);
            $stmt2->bind_param("di", $new_balance, $balakedara);
            $stmt2->execute();

            if ($stmt2->affected_rows > 0) 
            {
                log_message("Balance Updated Successfully: " . $new_balance);
            } else 
            {
                log_message("Balance update failed or no rows affected.");
            }

            $stmt2->close();
        }
    }

    log_message("UPDATE SUCCESS: $affectedRows record(s) modified");
    log_message("NEW VALUES: dharavahi=$transactionNo, sthiti={$status['sthiti']}, tike={$status['tike']}");
    log_message("PROCESSING COMPLETED SUCCESSFULLY");
    echo "success";

} catch (Exception $e) {
    http_response_code(500);
    log_message("PROCESSING FAILED: " . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'orderNo' => $orderNo ?? 'unknown'
    ]);
}
