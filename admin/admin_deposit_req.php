<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// Verify CSRF token first
$token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!verify_csrf_token($token)) {
    echo "2"; // Security error
    exit;
}

// Manual deposit Approve/Reject is disabled (automated gateway verification only)
echo "2";
exit;

// 1. Approve Recharge Flow
if (isset($_POST['app'])) {
    $uid = $_POST['uid'];
    $deposit = safe_amount($_POST['amount']);
    $sid = intval($_POST['sid']);
    $dt = $_POST['date'];

    try {
        $pdo->beginTransaction();

        // Check if deposit row exists and is still pending (sthiti = 0) with a row-level lock
        $stmt_dep = $pdo->prepare("SELECT shonu, sthiti FROM thevani WHERE shonu = ? FOR UPDATE");
        $stmt_dep->execute([$sid]);
        $depositRow = $stmt_dep->fetch();

        if (!$depositRow || $depositRow['sthiti'] != 0) {
            // Already processed or invalid
            $pdo->rollBack();
            echo "1~" . $sid; // Return success to hide row visually in grid
            exit;
        }

        // Get user wallet balance with row-level lock
        $stmt_wal = $pdo->prepare("SELECT motta FROM shonu_kaichila WHERE balakedara = ? FOR UPDATE");
        $stmt_wal->execute([$uid]);
        $rup = $stmt_wal->fetch();
        $current_wallet = safe_amount($rup['motta'] ?? 0);

        // Find referrer details
        $stmt_user = $pdo->prepare("SELECT code FROM shonu_subjects WHERE id = ?");
        $stmt_user->execute([$uid]);
        $selfUser = $stmt_user->fetch();
        $ref_code = $selfUser['code'] ?? '';

        $refid = null;
        if (!empty($ref_code)) {
            $stmt_ref = $pdo->prepare("SELECT id FROM shonu_subjects WHERE owncode = ?");
            $stmt_ref->execute([$ref_code]);
            $refArray = $stmt_ref->fetch();
            $refid = $refArray['id'] ?? null;
        }

        // Determine if this is the user's first recharge (sthiti = 1)
        $stmt_first = $pdo->prepare("SELECT COUNT(*) AS approved_count FROM thevani WHERE balakedara = ? AND sthiti = '1'");
        $stmt_first->execute([$uid]);
        $firstRow = $stmt_first->fetch();
        $first_count = intval($firstRow['approved_count'] ?? 0);

        $refbn = 0.00;
        // Keep the boilerplate referer bonus logic but float-safe
        if ($first_count == 0 && $refid) {
            // If they want to implement active referral commission payouts, calculate refbn here
            $refbn = 0.00; 
        }

        $addmoney = $current_wallet + $deposit; // Decimal-safe summation

        // Update user's wallet
        $stmt_up_wal = $pdo->prepare("UPDATE shonu_kaichila SET motta = ? WHERE balakedara = ?");
        $stmt_up_wal->execute([$addmoney, $uid]);

        // Update the deposit state in thevani to approved (sthiti = '1')
        $stmt_up_dep = $pdo->prepare("UPDATE thevani SET sthiti = '1' WHERE shonu = ?");
        $stmt_up_dep->execute([$sid]);

        // Credit referrer if referral bonus applies
        if ($refid && $refbn > 0) {
            $stmt_ref_wal = $pdo->prepare("UPDATE shonu_kaichila SET motta = motta + ? WHERE balakedara = ?");
            $stmt_ref_wal->execute([$refbn, $refid]);
        }

        // Log this action
        log_activity($pdo, $_SESSION['unohs'], "approve_deposit", $uid, "Approved deposit ID: $sid, amount: $deposit");

        $pdo->commit();
        echo "1~" . $sid; // Return success format
    } catch (\Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Error in admin_deposit_req.php (Approve): " . $e->getMessage());
        echo "2";
    }
}

// 2. Reject Recharge Flow
elseif (isset($_POST['rej'])) {
    $uid = $_POST['uid'];
    $deposit = safe_amount($_POST['amount']);
    $sid = intval($_POST['sid']);

    try {
        $pdo->beginTransaction();

        // Lock row and check if deposit is pending
        $stmt_dep = $pdo->prepare("SELECT shonu, sthiti FROM thevani WHERE shonu = ? FOR UPDATE");
        $stmt_dep->execute([$sid]);
        $depositRow = $stmt_dep->fetch();

        if (!$depositRow || $depositRow['sthiti'] != 0) {
            $pdo->rollBack();
            echo "1~" . $sid;
            exit;
        }

        // Set status to rejected (sthiti = '2')
        $stmt_rej = $pdo->prepare("UPDATE thevani SET sthiti = '2' WHERE shonu = ?");
        $stmt_rej->execute([$sid]);

        // Log action
        log_activity($pdo, $_SESSION['unohs'], "reject_deposit", $uid, "Rejected deposit ID: $sid, amount: $deposit");

        $pdo->commit();
        echo "1~" . $sid;
    } catch (\Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Error in admin_deposit_req.php (Reject): " . $e->getMessage());
        echo "2";
    }
} else {
    echo "2";
}
?>