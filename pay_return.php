<?php
/**
 * WatchPay Return URL (page_url): /pay_return.php?order=<mch_order_no>
 * - iOS Safari iframe breakout
 * - Safe 30-min session restoration
 * - Real server-side status verification via WatchPay /query/pay (2.5s timeout)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Kolkata');

require_once __DIR__ . '/pay/db_connection.php';
require_once __DIR__ . '/includes/watchpay.php';

watchpay_ensure_tables($conn);
$settings = watchpay_get_settings($conn);

$mchOrderNo = trim((string)($_GET['order'] ?? $_GET['mch_order_no'] ?? $_GET['mchOrderNo'] ?? ''));
$dep = null;

if ($mchOrderNo !== '') {
    $nowIst = date('Y-m-d H:i:s');
    $stmt = $conn->prepare("
        SELECT d.*, TIMESTAMPDIFF(MINUTE, d.created_at, ?) AS age_minutes,
               u.mobile AS user_mobile, u.status AS user_status
        FROM `deposits` d
        LEFT JOIN `shonu_subjects` u ON u.id = d.user_id
        WHERE d.mch_order_no = ?
        LIMIT 1
    ");
    if ($stmt) {
        $stmt->bind_param('ss', $nowIst, $mchOrderNo);
        $stmt->execute();
        $dep = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

// Safely restore PHP session if missing, only for valid orders created within 30 minutes for active users
if ($dep && empty($_SESSION['user_id'])) {
    $ageMinutes = (int)($dep['age_minutes'] ?? 9999);
    $userActive = ((int)($dep['user_status'] ?? 0) === 1);
    if ($ageMinutes >= 0 && $ageMinutes <= 30 && $userActive) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$dep['user_id'];
        $_SESSION['mobile']  = (string)($dep['user_mobile'] ?? '');
    }
}

// If still pending, perform a single quick server-side query to WatchPay (2.5s timeout)
if ($dep && $dep['status'] === 'pending') {
    $q = watchpay_query_order($settings, $mchOrderNo, 2.5);
    if (!empty($q['paid'])) {
        $approveRes = watchpay_approve_deposit_atomic(
            $conn,
            $mchOrderNo,
            (string)($q['gateway_order_no'] ?? ''),
            (string)($q['utr_ref'] ?? ''),
            'Auto-approved via WatchPay return query'
        );
        if (!empty($approveRes['ok'])) {
            $dep['status'] = 'approved';
        }
    } elseif (!empty($q['failed'])) {
        $depId = (int)$dep['id'];
        $note = 'Failed via WatchPay return query (tradeResult=' . ($q['tradeResult'] ?? '') . ')';
        $stmtFail = $conn->prepare("UPDATE `deposits` SET `status` = 'failed', `admin_note` = ?, `processed_at` = NOW() WHERE `id` = ? AND `status` = 'pending'");
        if ($stmtFail) {
            $stmtFail->bind_param('si', $note, $depId);
            $stmtFail->execute();
            $stmtFail->close();
        }
        $stmtThev = $conn->prepare("UPDATE `thevani` SET `sthiti` = '2' WHERE `dharavahi` = ? AND `sthiti` = '0'");
        if ($stmtThev) {
            $stmtThev->bind_param('s', $mchOrderNo);
            $stmtThev->execute();
            $stmtThev->close();
        }
        $dep['status'] = 'failed';
    }
}

$status = $dep ? (string)$dep['status'] : 'failed';
$amountDisplay = $dep ? number_format((float)$dep['amount'], 2) : '0.00';
$historyUrl = '/#/wallet/RechargeHistory';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>
      if (window.top && window.top !== window.self) {
        try { window.top.location.replace(window.location.href); }
        catch (e) { try { window.top.location.href = window.location.href; } catch (_e) {} }
      }
    </script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Status - Shree.Win</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(160deg, #0b1120 0%, #111827 100%);
            color: #f8fafc;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            padding: 20px;
        }
        .card {
            width: 100%;
            max-width: 420px;
            background: rgba(30, 41, 59, 0.92);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 32px 24px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        }
        .icon-circle {
            width: 72px;
            height: 72px;
            margin: 0 auto 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            font-weight: 700;
        }
        .approved .icon-circle { background: rgba(16, 185, 129, 0.18); color: #34d399; border: 2px solid #10b981; }
        .pending  .icon-circle { background: rgba(245, 158, 11, 0.18); color: #fbbf24; border: 2px solid #f59e0b; }
        .failed   .icon-circle { background: rgba(239, 68, 68, 0.18);  color: #f87171; border: 2px solid #ef4444; }
        h1 { margin: 0 0 8px; font-size: 22px; font-weight: 700; }
        .approved h1 { color: #34d399; }
        .pending  h1 { color: #fbbf24; }
        .failed   h1 { color: #f87171; }
        .amount { font-size: 28px; font-weight: 800; margin: 10px 0; color: #ffffff; }
        .order-no { font-size: 12px; color: #94a3b8; font-family: monospace; margin-bottom: 14px; word-break: break-all; }
        p.desc { margin: 0 0 22px; color: #cbd5e1; font-size: 14px; line-height: 1.55; }
        .btn {
            display: inline-block;
            width: 100%;
            padding: 13px 18px;
            border-radius: 12px;
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
        }
        .redirect-note { margin-top: 14px; font-size: 12px; color: #94a3b8; }
    </style>
</head>
<body>
<?php
$stateClass = ($status === 'approved') ? 'approved' : (($status === 'pending') ? 'pending' : 'failed');
?>
<div class="card <?php echo $stateClass; ?>">
    <?php if ($status === 'approved'): ?>
        <div class="icon-circle">&#10003;</div>
        <h1>Payment Successful!</h1>
        <div class="amount">&#8377;<?php echo htmlspecialchars($amountDisplay, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php if ($mchOrderNo !== ''): ?>
            <div class="order-no">Order: <?php echo htmlspecialchars($mchOrderNo, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <p class="desc">Your wallet has been credited automatically. Thank you for playing on Shree.Win.</p>
    <?php elseif ($status === 'pending'): ?>
        <div class="icon-circle">&#9201;</div>
        <h1>Verification Pending</h1>
        <div class="amount">&#8377;<?php echo htmlspecialchars($amountDisplay, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php if ($mchOrderNo !== ''): ?>
            <div class="order-no">Order: <?php echo htmlspecialchars($mchOrderNo, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <p class="desc">We have not received bank confirmation yet. Wrong or fake UTR submissions will automatically fail and will not be credited.</p>
    <?php else: ?>
        <div class="icon-circle">&#10005;</div>
        <h1>Payment Failed</h1>
        <?php if ($dep): ?>
            <div class="amount">&#8377;<?php echo htmlspecialchars($amountDisplay, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <?php if ($mchOrderNo !== ''): ?>
            <div class="order-no">Order: <?php echo htmlspecialchars($mchOrderNo, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <p class="desc">This payment could not be verified or has expired. No funds were credited.</p>
    <?php endif; ?>

    <a class="btn" href="<?php echo $historyUrl; ?>" target="_top">View Transaction History</a>
    <div class="redirect-note">Redirecting to transaction history in 2 seconds...</div>
</div>

<script>
    setTimeout(function () {
        var target = <?php echo json_encode($historyUrl); ?>;
        try {
            if (window.top && window.top !== window.self) {
                window.top.location.href = target;
            } else {
                window.location.href = target;
            }
        } catch (e) {
            window.location.href = target;
        }
    }, 2000);
</script>
</body>
</html>
