<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// Verify CSRF Token
$token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!verify_csrf_token($token)) {
    echo "0";
    exit;
}

if (isset($_POST['editid']) && isset($_POST['amount'])) {
    $amount = safe_amount($_POST['amount']);
    $roleid = intval($_POST['editid']);

    try {
        $pdo->beginTransaction();

        // Check current balance for log details
        $stmt_check = $pdo->prepare("SELECT motta FROM `shonu_kaichila` WHERE `balakedara` = ? FOR UPDATE");
        $stmt_check->execute([$roleid]);
        $old_balance = safe_amount($stmt_check->fetch()['motta'] ?? 0);

        // Update balance safely
        $stmt = $pdo->prepare("UPDATE `shonu_kaichila` SET `motta` = ? WHERE `balakedara` = ?");
        $stmt->execute([$amount, $roleid]);

        // Log this adjustment
        log_activity(
            $pdo, 
            $_SESSION['unohs'], 
            "adjust_wallet", 
            $roleid, 
            "Adjusted wallet balance from " . $old_balance . " to " . $amount
        );

        $pdo->commit();
        echo "1"; // Success
    } catch (\Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Error in updatewalletNow.php: " . $e->getMessage());
        echo "0";
    }
} else {
    echo "0";
}
?>