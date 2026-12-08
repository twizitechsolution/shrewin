<?php
// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// Handle toggle ban POST request safely using PDO and CSRF
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['toggleBan'])) {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verify_csrf_token($token)) {
        die("Security validation failed.");
    }

    $userid = intval($_POST['userid']);
    $current_status = intval($_POST['status']);
    $new_status = ($current_status == 1) ? 0 : 1;
    
    try {
        $stmt = $pdo->prepare("UPDATE shonu_subjects SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $userid]);
        log_activity($pdo, $_SESSION['unohs'], "toggle_user_status", $userid, "Set status to: $new_status");
        header("Location: banbybet.php");
        exit;
    } catch (\Exception $e) {
        error_log("Error in banbybet.php toggle status: " . $e->getMessage());
    }
}

try {
    // 1. Fetch direct users list
    $all_users_stmt = $pdo->query("SELECT id, mobile, status FROM shonu_subjects");

    // 2. Fetch direct hedging / illegal bets
    $illegal_bets_stmt = $pdo->query("
        SELECT byabaharkarta, kalaparichaya, COUNT(DISTINCT ojana) as bet_type_count
        FROM (
            SELECT byabaharkarta, kalaparichaya, ojana FROM bajikattuttate_zehn
            UNION ALL
            SELECT byabaharkarta, kalaparichaya, ojana FROM bajikattuttate
            UNION ALL
            SELECT byabaharkarta, kalaparichaya, ojana FROM bajikattuttate_drei
            UNION ALL
            SELECT byabaharkarta, kalaparichaya, ojana FROM bajikattuttate_funf
            UNION ALL
            SELECT byabaharkarta, kalaparichaya, ojana FROM bajikattuttate_trx
            UNION ALL
            SELECT byabaharkarta, kalaparichaya, ojana FROM bajikattuttate_trx3
            UNION ALL
            SELECT byabaharkarta, kalaparichaya, ojana FROM bajikattuttate_trx5
            UNION ALL
            SELECT byabaharkarta, kalaparichaya, ojana FROM bajikattuttate_trx10
        ) AS all_bets
        GROUP BY byabaharkarta, kalaparichaya
        HAVING bet_type_count > 1
    ");

    $warnings = [];
    while ($row = $illegal_bets_stmt->fetch()) {
        $warnings[$row['byabaharkarta']] = "Placed bets on multiple types in the same period (Period: " . $row['kalaparichaya'] . ")";
    }
} catch (\Exception $e) {
    error_log("Error loading betting systems data in banbybet.php: " . $e->getMessage());
    die("Database fetch error occurred.");
}

$page_title = 'Hedging Bets Monitor';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include page layout view
include __DIR__ . '/pages/banbybet.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>