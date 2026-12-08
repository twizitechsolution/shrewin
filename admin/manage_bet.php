<?php
// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// Handle delete transaction action
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_transaction'])) {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verify_csrf_token($token)) {
        die("Security validation failed.");
    }

    $transaction_id = intval($_POST['transaction_id']);
    try {
        $stmt = $pdo->prepare("DELETE FROM user_extra_funds WHERE id = ?");
        $stmt->execute([$transaction_id]);
        log_activity($pdo, $_SESSION['unohs'], "delete_extra_funds", $transaction_id, "Deleted extra funds transaction ID: $transaction_id");
        echo '<script type="text/JavaScript"> alert("Transaction deleted successfully!"); window.location.href="manage_bet.php";</script>';
        exit;
    } catch (\Exception $e) {
        error_log("Error in manage_bet.php deletion: " . $e->getMessage());
        echo '<script type="text/JavaScript"> alert("Failed to delete transaction!"); </script>';
    }
}

// Handle transaction submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['userid']) && isset($_POST['amount']) && isset($_POST['transaction_type'])) {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verify_csrf_token($token)) {
        die("Security validation failed.");
    }

    $userid = intval($_POST['userid']);
    $amount = safe_amount($_POST['amount']);
    $transaction_type = trim($_POST['transaction_type']);
    
    if ($userid <= 0 || $amount <= 0 || empty($transaction_type)) {
        echo '<script type="text/JavaScript"> alert("All fields are required!"); </script>';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO user_extra_funds (userid, amount, transaction_type) VALUES (?, ?, ?)");
            $stmt->execute([$userid, $amount, $transaction_type]);
            log_activity($pdo, $_SESSION['unohs'], "add_extra_funds", $userid, "Transaction Type: $transaction_type, Amount: $amount");
            echo '<script type="text/JavaScript"> alert("Transaction completed successfully!"); window.location.href="manage_bet.php";</script>';
            exit;
        } catch (\Exception $e) {
            error_log("Error in manage_bet.php insertion: " . $e->getMessage());
            echo '<script type="text/JavaScript"> alert("Transaction failed!"); </script>';
        }
    }
}

try {
    $transactions = $pdo->query("SELECT * FROM user_extra_funds ORDER BY created_at DESC");
} catch (\Exception $e) {
    error_log("Error in manage_bet.php: " . $e->getMessage());
    die("Database transaction history load failed.");
}

$page_title = 'Manage Extra Funds';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include page layout view
include __DIR__ . '/pages/manage_bet.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>