<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['editid'])) {
    // CSRF verification
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verify_csrf_token($token)) {
        echo "0";
        exit;
    }

    $amount = safe_amount($_POST['amount'] ?? 0);
    $roleid = $_POST['editid'];
    $formatted_time = date('Y-m-d H:i:s');

    try {
        $pdo->beginTransaction();

        // 1. Update the shonu_kaichila table safely with decimals
        $stmt_wallet = $pdo->prepare("UPDATE `shonu_kaichila` SET `motta` = `motta` + ? WHERE `balakedara` = ?");
        $stmt_wallet->execute([$amount, $roleid]);

        // 2. Fetch the max ID first to fix MySQL Error 1093
        $stmt_select = $pdo->prepare("SELECT MAX(macau) AS max_macau FROM `dailysalary` WHERE `userid` = ?");
        $stmt_select->execute([$roleid]);
        $row = $stmt_select->fetch();
        $max_macau = $row['max_macau'] ?? null;

        if ($max_macau) {
            // Update the dailysalary record status
            $stmt_salary = $pdo->prepare("UPDATE `dailysalary` SET `status` = 1, `createdate` = ? WHERE `macau` = ?");
            $stmt_salary->execute([$formatted_time, $max_macau]);
            
            // Log admin activity
            log_activity($pdo, $_SESSION['unohs'], "approve_salary", $roleid, "Paid salary amount: " . $amount);

            $pdo->commit();
            echo "1"; // Success
        } else {
            $pdo->rollBack();
            echo "0"; // No salary records found to update status
        }
    } catch (\Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Error in updatewalbalNow.php: " . $e->getMessage());
        echo "0"; // Failure
    }
} else {
    echo "0";
}
?>
