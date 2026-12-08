<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate CSRF token first
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verify_csrf_token($token)) {
        echo 0;
        exit;
    }

    $editid = $_POST['editid'] ?? null;
    $amount = $_POST['amount'] ?? null;
    
    if (empty($editid) || $amount === null) {
        echo 0;
        exit;
    }
    
    if (!is_numeric($amount)) {
        echo 0;
        exit;
    }
    
    $amount = safe_amount($amount);

    try {
        $pdo->beginTransaction();

        // Fix MySQL Error 1093: Fetch the MAX(macau) ID first in PHP to avoid subquery on target table
        $stmt_select = $pdo->prepare("SELECT MAX(macau) AS max_macau FROM dailysalary WHERE userid = ?");
        $stmt_select->execute([$editid]);
        $row = $stmt_select->fetch();
        $max_macau = $row['max_macau'] ?? null;

        if ($max_macau) {
            // Perform the update safely
            $stmt_update = $pdo->prepare("UPDATE dailysalary SET salary = ? WHERE macau = ?");
            $stmt_update->execute([$amount, $max_macau]);
            
            // Log this action
            log_activity($pdo, $_SESSION['unohs'], "update_salary", $editid, "Set salary to: " . $amount);

            $pdo->commit();
            echo 1; // Success
        } else {
            $pdo->rollBack();
            echo 0; // No salary record found for user
        }
    } catch (\Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Error in updatesalaryNow.php: " . $e->getMessage());
        echo 0; // Failure
    }
} else {
    echo 0; // Not a POST request
}
?>