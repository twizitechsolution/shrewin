<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verify_csrf_token($token)) {
        die("Security validation failed.");
    }

    $username = trim($_POST['username'] ?? '');

    if ($username !== '' && is_numeric($username) && $username >= 0 && $username <= 9) {
        try {
            $pdo->beginTransaction();
            $pdo->query("UPDATE hastacalita_phalitansa_trx10 SET sthiti='0'");
            $stmt = $pdo->prepare("UPDATE hastacalita_phalitansa_trx10 SET sthiti='1' WHERE sankhye = ?");
            $stmt->execute([$username]);
            log_activity($pdo, $_SESSION['unohs'], "trx10_prediction", null, "Forced result: " . $username);
            $pdo->commit();
            header("Location: trx10min.php");
        } catch (\Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("Error in itticina_geluvu_trx_zehn.php: " . $e->getMessage());
            echo "Error setting prediction.";
        }
    } else {
        echo "Invalid prediction number.";
    }
}
?>
