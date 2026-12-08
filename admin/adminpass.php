<?php
// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verify_csrf_token($token)) {
        echo json_encode(["status" => "error", "message" => "Security verification failed."]);
        exit;
    }

    $newpass = trim($_POST['newupi'] ?? '');

    if (empty($newpass) || strlen($newpass) < 4) {
        echo json_encode(["status" => "error", "message" => "Password must be at least 4 characters."]);
        exit;
    }

    try {
        // Hash the new password securely with bcrypt
        $hashed = password_hash($newpass, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE nirvahaka_shonu SET guptapada = ? WHERE unohs = ?");
        $stmt->execute([$hashed, $_SESSION['unohs']]);
        
        log_activity($pdo, $_SESSION['unohs'], "change_password", $_SESSION['unohs'], "Updated admin password");
        
        echo json_encode(["status" => "success", "message" => "Password updated successfully."]);
    } catch (\Exception $e) {
        error_log("Error changing admin password: " . $e->getMessage());
        echo json_encode(["status" => "error", "message" => "A database error occurred."]);
    }
    exit;
}

$page_title = 'Settings - Admin Password';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include view layout
include __DIR__ . '/pages/adminpass.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>
