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

if (isset($_POST['type']) && isset($_POST['id'])) {
    $type = $_POST['type'];
    $userId = intval($_POST['id']);

    try {
        if ($type === 'chk') {
            // Ban the user
            $stmt = $pdo->prepare("UPDATE `shonu_subjects` SET `status` = '0', `akshinak` = NULL WHERE `id` = ?");
            $stmt->execute([$userId]);
            log_activity($pdo, $_SESSION['unohs'], "ban_user", $userId, "Banned user ID: $userId");
            echo "1";
        } 
        elseif ($type === 'unchk') {
            // Unban/Activate the user
            $stmt = $pdo->prepare("UPDATE `shonu_subjects` SET `status` = '1' WHERE `id` = ?");
            $stmt->execute([$userId]);
            log_activity($pdo, $_SESSION['unohs'], "unban_user", $userId, "Unbanned user ID: $userId");
            echo "1";
        } 
        elseif ($type === 'delete') {
            // Delete the user
            $stmt = $pdo->prepare("DELETE FROM `shonu_subjects` WHERE `id` = ?");
            $stmt->execute([$userId]);
            log_activity($pdo, $_SESSION['unohs'], "delete_user", $userId, "Deleted user ID: $userId");
            echo "1";
        } else {
            echo "0";
        }
    } catch (\Exception $e) {
        error_log("Error in manage_userAction.php: " . $e->getMessage());
        echo "0";
    }
} else {
    echo "0";
}
?>