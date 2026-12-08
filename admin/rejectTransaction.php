<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['rejectid'])) {
    // CSRF verification
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verify_csrf_token($token)) {
        echo "0";
        exit;
    }

    $roleid = intval($_POST['rejectid']);

    try {
        $pdo->beginTransaction();

        // Fetch max macau ID first to avoid MySQL 1093 error and subquery issues
        $stmt_select = $pdo->prepare("SELECT MAX(macau) AS max_macau FROM `dailysalary` WHERE `userid` = ?");
        $stmt_select->execute([$roleid]);
        $row = $stmt_select->fetch();
        $max_macau = $row['max_macau'] ?? null;

        if ($max_macau) {
            $stmt_delete = $pdo->prepare("DELETE FROM `dailysalary` WHERE `macau` = ?");
            $stmt_delete->execute([$max_macau]);
            
            // Log admin activity
            log_activity($pdo, $_SESSION['unohs'], "reject_salary", $roleid, "Rejected/deleted daily salary request");

            $pdo->commit();
            echo "1"; // Success
        } else {
            $pdo->rollBack();
            echo "0"; // No salary record to delete
        }
    } catch (\Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Error in rejectTransaction.php: " . $e->getMessage());
        echo "0";
    }
} else {
    echo "0";
}
?>
