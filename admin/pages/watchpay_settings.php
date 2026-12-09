<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}

// Ensure settings and deposits tables exist
$pdo->exec("
    CREATE TABLE IF NOT EXISTS `settings` (
        `setting_key` VARCHAR(100) NOT NULL,
        `setting_value` TEXT NULL,
        `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`setting_key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
$pdo->exec("
    CREATE TABLE IF NOT EXISTS `deposits` (
        `id` INT NOT NULL AUTO_INCREMENT,
        `user_id` BIGINT NOT NULL,
        `amount` DECIMAL(14,2) NOT NULL,
        `gateway` VARCHAR(50) NOT NULL DEFAULT 'watchpay',
        `mch_order_no` VARCHAR(64) NOT NULL,
        `gateway_order_no` VARCHAR(128) NULL,
        `utr_ref` VARCHAR(128) NULL,
        `status` ENUM('pending', 'approved', 'failed', 'rejected') NOT NULL DEFAULT 'pending',
        `admin_note` VARCHAR(255) NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `processed_at` DATETIME NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `uniq_mch_order_no` (`mch_order_no`),
        KEY `idx_user_status_created` (`user_id`, `status`, `created_at`),
        KEY `idx_status_created` (`status`, `created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

$saveMessage = null;
$saveError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_watchpay'])) {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $saveError = 'Invalid security token. Please refresh and try again.';
    } else {
        $enabled = (isset($_POST['watchpay_enabled']) && $_POST['watchpay_enabled'] === '1') ? '1' : '0';
        $baseUrl = rtrim(trim((string)($_POST['watchpay_base_url'] ?? 'https://api.wataiglobal.com')), '/');
        $mchId = trim((string)($_POST['watchpay_mch_id'] ?? ''));
        $payinKey = trim((string)($_POST['watchpay_payin_key'] ?? ''));
        $payType = trim((string)($_POST['watchpay_pay_type'] ?? '101'));
        if ($payType === '') {
            $payType = '101';
        }
        $siteBaseUrl = rtrim(trim((string)($_POST['site_base_url'] ?? '')), '/');

        $pairs = [
            'watchpay_enabled'   => $enabled,
            'watchpay_base_url'  => $baseUrl,
            'watchpay_mch_id'    => $mchId,
            'watchpay_payin_key' => $payinKey,
            'watchpay_pay_type'  => $payType,
            'site_base_url'      => $siteBaseUrl,
        ];

        $stmt = $pdo->prepare("
            INSERT INTO `settings` (`setting_key`, `setting_value`)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`)
        ");
        foreach ($pairs as $k => $v) {
            $stmt->execute([$k, $v]);
        }

        log_activity($pdo, $_SESSION['unohs'], 'update_watchpay_settings', null, "Updated WatchPay config (enabled=$enabled, base_url=$baseUrl)");
        $saveMessage = 'WatchPay settings saved successfully.';
    }
}

$cfg = [
    'watchpay_enabled'   => '0',
    'watchpay_base_url'  => 'https://api.wataiglobal.com',
    'watchpay_mch_id'    => '',
    'watchpay_payin_key' => '',
    'watchpay_pay_type'  => '101',
    'site_base_url'      => '',
];
$rows = $pdo->query("SELECT `setting_key`, `setting_value` FROM `settings` WHERE `setting_key` IN ('watchpay_enabled','watchpay_base_url','watchpay_mch_id','watchpay_payin_key','watchpay_pay_type','site_base_url')")->fetchAll();
foreach ($rows as $r) {
    $cfg[$r['setting_key']] = (string)($r['setting_value'] ?? '');
}

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$detectedOrigin = !empty($cfg['site_base_url']) ? rtrim($cfg['site_base_url'], '/') : ($scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));
$notifyUrl = $detectedOrigin . '/api/watchpay_notify.php';
$returnUrl = $detectedOrigin . '/pay_return.php?order=<mch_order_no>';

$recentDeposits = $pdo->query("SELECT * FROM `deposits` ORDER BY `id` DESC LIMIT 50")->fetchAll();
?>
<div class="row g-4 mb-4">
    <div class="col-12 col-xl-6">
        <div class="glass-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="font-outfit m-0">WatchPay (Payin) Configuration</h5>
                <?php if ($cfg['watchpay_enabled'] === '1'): ?>
                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">ENABLED</span>
                <?php else: ?>
                    <span class="badge bg-secondary rounded-pill px-3 py-1">DISABLED</span>
                <?php endif; ?>
            </div>

            <?php if ($saveMessage): ?>
                <div class="alert alert-success py-2 small"><?php echo xss_escape($saveMessage); ?></div>
            <?php endif; ?>
            <?php if ($saveError): ?>
                <div class="alert alert-danger py-2 small"><?php echo xss_escape($saveError); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <input type="hidden" name="save_watchpay" value="1">

                <div class="mb-3">
                    <label class="form-label small text-muted fw-semibold">WatchPay Gateway Status</label>
                    <select name="watchpay_enabled" class="form-select bg-dark text-light border-secondary">
                        <option value="1" <?php echo $cfg['watchpay_enabled'] === '1' ? 'selected' : ''; ?>>Enabled (Automated Payin)</option>
                        <option value="0" <?php echo $cfg['watchpay_enabled'] !== '1' ? 'selected' : ''; ?>>Disabled</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small text-muted fw-semibold">WatchPay Base URL (no trailing slash)</label>
                    <input type="url" name="watchpay_base_url" class="form-control bg-dark text-light border-secondary"
                           value="<?php echo xss_escape($cfg['watchpay_base_url']); ?>"
                           placeholder="https://api.wataiglobal.com" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label small text-muted fw-semibold">Merchant ID (watchpay_mch_id)</label>
                        <input type="text" name="watchpay_mch_id" class="form-control bg-dark text-light border-secondary"
                               value="<?php echo xss_escape($cfg['watchpay_mch_id']); ?>"
                               placeholder="Enter WatchPay Merchant ID">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted fw-semibold">Pay Type</label>
                        <input type="text" name="watchpay_pay_type" class="form-control bg-dark text-light border-secondary"
                               value="<?php echo xss_escape($cfg['watchpay_pay_type'] ?: '101'); ?>"
                               placeholder="101">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small text-muted fw-semibold">Merchant Payin Secret Key (watchpay_payin_key)</label>
                    <input type="password" name="watchpay_payin_key" class="form-control bg-dark text-light border-secondary"
                           value="<?php echo xss_escape($cfg['watchpay_payin_key']); ?>"
                           placeholder="Enter WatchPay Payin MD5 Key" autocomplete="off">
                </div>

                <div class="mb-4">
                    <label class="form-label small text-muted fw-semibold">Site Base URL Override (Optional HTTPS Origin)</label>
                    <input type="url" name="site_base_url" class="form-control bg-dark text-light border-secondary"
                           value="<?php echo xss_escape($cfg['site_base_url']); ?>"
                           placeholder="https://shreewin60.com">
                    <div class="form-text text-muted small">Leave blank to auto-detect current HTTPS host. Used for notify_url and page_url.</div>
                </div>

                <button type="submit" class="btn btn-indigo px-4">
                    <i class="bi bi-save me-1"></i> Save WatchPay Settings
                </button>
            </form>
        </div>
    </div>

    <div class="col-12 col-xl-6">
        <div class="glass-card p-4 mb-4">
            <h5 class="font-outfit mb-3">Gateway Endpoints & Protection Rules</h5>
            <div class="mb-3">
                <label class="form-label small text-muted">Async Webhook (notify_url)</label>
                <input type="text" class="form-control form-control-sm bg-dark text-info border-secondary font-monospace" value="<?php echo xss_escape($notifyUrl); ?>" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label small text-muted">Return URL (page_url)</label>
                <input type="text" class="form-control form-control-sm bg-dark text-info border-secondary font-monospace" value="<?php echo xss_escape($returnUrl); ?>" readonly>
            </div>
            <ul class="small text-muted mb-0 ps-3">
                <li><strong>Anti-Spam:</strong> Max <strong>5</strong> pending orders &amp; max <strong>8</strong> unpaid attempts per user per 60 minutes.</li>
                <li><strong>Anti-Fake-UTR:</strong> Manual deposit Approve/Reject is locked. Crediting happens only after WatchPay MD5 verification or <code>/query/pay</code> confirmation.</li>
                <li><strong>Auto-Expiry:</strong> Pending orders older than 60 minutes are re-queried and expired automatically.</li>
            </ul>
        </div>
    </div>

    <div class="col-12">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-3">Recent WatchPay Deposits</h5>
            <div class="table-responsive">
                <table class="table custom-table text-light align-middle table-sm" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User ID</th>
                            <th>Amount (₹)</th>
                            <th>Merchant Order No</th>
                            <th>Gateway Order No</th>
                            <th>UTR / Ref</th>
                            <th>Status</th>
                            <th>Note</th>
                            <th>Created</th>
                            <th>Processed</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentDeposits as $dep): ?>
                            <?php
                            $st = $dep['status'];
                            $badge = 'bg-warning text-dark';
                            if ($st === 'approved') $badge = 'bg-success';
                            elseif ($st === 'failed' || $st === 'rejected') $badge = 'bg-danger';
                            ?>
                            <tr>
                                <td>#<?php echo (int)$dep['id']; ?></td>
                                <td><a href="user-details.php?user=<?php echo (int)$dep['user_id']; ?>" class="text-info text-decoration-none">#<?php echo (int)$dep['user_id']; ?></a></td>
                                <td class="fw-bold text-success">₹<?php echo number_format((float)$dep['amount'], 2); ?></td>
                                <td><code class="font-monospace"><?php echo xss_escape($dep['mch_order_no']); ?></code></td>
                                <td><small class="font-monospace text-muted"><?php echo xss_escape($dep['gateway_order_no'] ?? '-'); ?></small></td>
                                <td><small class="font-monospace text-info"><?php echo xss_escape($dep['utr_ref'] ?? '-'); ?></small></td>
                                <td><span class="badge <?php echo $badge; ?>"><?php echo strtoupper(xss_escape($st)); ?></span></td>
                                <td><small class="text-muted"><?php echo xss_escape($dep['admin_note'] ?? ''); ?></small></td>
                                <td><small class="text-muted"><?php echo xss_escape($dep['created_at']); ?></small></td>
                                <td><small class="text-muted"><?php echo xss_escape($dep['processed_at'] ?? '-'); ?></small></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recentDeposits)): ?>
                            <tr><td colspan="10" class="text-center text-muted py-4">No WatchPay deposit orders yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
