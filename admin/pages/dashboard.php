<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}

$curdate = date('Y-m-d');

// Fetch Metrics safely
try {
    // Today User Join
    $stmt = $pdo->prepare("SELECT count(*) as total_user FROM shonu_subjects where status = 1 AND id NOT IN (SELECT balakedara FROM `demo` WHERE `sthiti`='1') AND DATE(createdate) = ?");
    $stmt->execute([$curdate]);
    $today_joins = intval($stmt->fetch()['total_user'] ?? 0);

    // Today's Recharge (Approved)
    $stmt = $pdo->prepare("SELECT sum(motta) as total, count(*) as cnt FROM thevani WHERE sthiti = '1' AND balakedara NOT IN (SELECT balakedara FROM `demo` WHERE `sthiti`='1') AND DATE(dinankavannuracisi) = ?");
    $stmt->execute([$curdate]);
    $row_tr = $stmt->fetch();
    $today_recharge = safe_amount($row_tr['total'] ?? 0);
    $today_recharge_count = intval($row_tr['cnt'] ?? 0);

    // Today's Withdrawal (Approved)
    $stmt = $pdo->prepare("SELECT sum(motta) as total, count(*) as cnt FROM hintegedukolli where sthiti = 1 AND balakedara NOT IN (SELECT balakedara FROM `demo` WHERE `sthiti`='1') AND DATE(dinankavannuracisi) = ?");
    $stmt->execute([$curdate]);
    $row_tw = $stmt->fetch();
    $today_withdrawal = safe_amount($row_tw['total'] ?? 0);
    $today_withdrawal_count = intval($row_tw['cnt'] ?? 0);

    // User Total Wallet Balance
    $stmt = $pdo->query("SELECT sum(motta) as total FROM shonu_kaichila where balakedara NOT IN (SELECT balakedara FROM `demo` WHERE `sthiti`='1') AND motta > 0");
    $user_balance = safe_amount($stmt->fetch()['total'] ?? 0);

    // Total Users
    $stmt = $pdo->query("SELECT count(*) as total FROM shonu_subjects where id NOT IN (SELECT balakedara FROM `demo` WHERE `sthiti`='1') AND status = 1");
    $total_users = intval($stmt->fetch()['total'] ?? 0);

    // Pending Recharges
    $stmt = $pdo->query("SELECT sum(motta) as total, count(*) as cnt FROM thevani where balakedara NOT IN (SELECT balakedara FROM `demo` WHERE `sthiti`='1') AND sthiti = '0'");
    $row_pr = $stmt->fetch();
    $pending_recharge = safe_amount($row_pr['total'] ?? 0);
    $pending_recharge_count = intval($row_pr['cnt'] ?? 0);

    // Pending Withdrawals
    $stmt = $pdo->query("SELECT sum(motta) as total, count(*) as cnt FROM hintegedukolli where balakedara NOT IN (SELECT balakedara FROM `demo` WHERE `sthiti`='1') AND sthiti = '0' AND (`gateway_status` IS NULL OR `gateway_status` != 1)");
    $row_pw = $stmt->fetch();
    $withdrawal_requests = safe_amount($row_pw['total'] ?? 0);
    $withdrawal_requests_count = intval($row_pw['cnt'] ?? 0);

    // Game Specific Turnovers (WinGo, K3, 5D, TRX)
    $wingo_tables = ['bajikattuttate', 'bajikattuttate_drei', 'bajikattuttate_funf', 'bajikattuttate_zehn'];
    $k3_tables    = ['bajikattuttate_kemuru', 'bajikattuttate_kemuru_drei', 'bajikattuttate_kemuru_funf', 'bajikattuttate_kemuru_zehn'];
    $d5_tables    = ['bajikattuttate_aidudi', 'bajikattuttate_aidudi_drei', 'bajikattuttate_aidudi_funf', 'bajikattuttate_aidudi_zehn'];
    $trx_tables   = ['bajikattuttate_trx', 'bajikattuttate_trx3', 'bajikattuttate_trx5', 'bajikattuttate_trx10'];

    $turnover_wingo = 0.00;
    $turnover_k3    = 0.00;
    $turnover_d5    = 0.00;
    $turnover_trx   = 0.00;
    $today_bet      = 0.00;
    $today_win      = 0.00;

    foreach (array_merge($wingo_tables, $k3_tables, $d5_tables, $trx_tables) as $table) {
        $st_b = $pdo->prepare("SELECT sum(ketebida) as total FROM `$table` where byabaharkarta NOT IN (SELECT balakedara FROM `demo` WHERE `sthiti`='1') AND DATE(tiarikala) = ?");
        $st_b->execute([$curdate]);
        $amt_b = safe_amount($st_b->fetch()['total'] ?? 0);

        $st_w = $pdo->prepare("SELECT sum(sesabida) as total FROM `$table` where `phalaphala` = 'gagner' AND byabaharkarta NOT IN (SELECT balakedara FROM `demo` WHERE `sthiti`='1') AND DATE(tiarikala) = ?");
        $st_w->execute([$curdate]);
        $amt_w = safe_amount($st_w->fetch()['total'] ?? 0);

        $today_bet += $amt_b;
        $today_win += $amt_w;

        if (in_array($table, $wingo_tables)) $turnover_wingo += $amt_b;
        elseif (in_array($table, $k3_tables)) $turnover_k3 += $amt_b;
        elseif (in_array($table, $d5_tables)) $turnover_d5 += $amt_b;
        elseif (in_array($table, $trx_tables)) $turnover_trx += $amt_b;
    }

    $today_profit = $today_bet - $today_win;
    $margin_percent = ($today_bet > 0) ? round(($today_profit / $today_bet) * 100, 1) : 0;

    // Fetch Active Period for WinGo 1M and TRX 1M
    $stmt_wg_cur = $pdo->query("SELECT atadaaidi FROM gelluonduhogu ORDER BY kramasankhye DESC LIMIT 1");
    $wingo_cur_period = $stmt_wg_cur->fetch()['atadaaidi'] ?? 'Waiting...';

    $stmt_trx_cur = $pdo->query("SELECT atadaaidi FROM gelluonduhogu_trx ORDER BY kramasankhye DESC LIMIT 1");
    $trx_cur_period = $stmt_trx_cur->fetch()['atadaaidi'] ?? 'Waiting...';

    // Fetch 5 Recent Pending Deposits
    $stmt_recent_dep = $pdo->query("SELECT * FROM thevani WHERE sthiti = '0' ORDER BY shonu DESC LIMIT 5");
    $recent_deposits = $stmt_recent_dep->fetchAll();

    // Fetch 5 Recent Pending Withdrawals
    $stmt_recent_wd = $pdo->query("SELECT w.*, (SELECT mobile FROM shonu_subjects WHERE id = w.balakedara) as mobile FROM hintegedukolli w WHERE w.sthiti = '0' ORDER BY w.shonu DESC LIMIT 5");
    $recent_withdrawals = $stmt_recent_wd->fetchAll();

} catch (\Exception $e) {
    error_log("Error loading dashboard metrics: " . $e->getMessage());
    $today_joins = $total_users = $today_recharge_count = $today_withdrawal_count = $pending_recharge_count = $withdrawal_requests_count = 0;
    $today_recharge = $today_withdrawal = $user_balance = $pending_recharge = $withdrawal_requests = $today_bet = $today_win = $today_profit = $margin_percent = 0.00;
    $turnover_wingo = $turnover_k3 = $turnover_d5 = $turnover_trx = 0.00;
    $wingo_cur_period = $trx_cur_period = 'N/A';
    $recent_deposits = $recent_withdrawals = [];
}
?>

<!-- Top Welcome & Real-Time Action Bar -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h3 class="font-outfit fw-bold text-white mb-1">Platform Executive Overview</h3>
        <p class="text-muted small mb-0">Real-time gaming liabilities, financial liquidity, and platform revenue metrics.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button id="soundToggleBtn" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-light" onclick="toggleAudioAlert()">
            <i class="mdi mdi-volume-high fs-6 text-indigo" id="soundIcon"></i>
            <span id="soundText">Audio Alerts: ON</span>
        </button>
        <a href="maruhondisi_gellalu.php" class="btn btn-sm btn-indigo d-flex align-items-center gap-2 px-3 py-2 rounded-3">
            <i class="mdi mdi-shield-crown fs-6"></i>
            <span>1-Click Outcome Controller</span>
        </a>
        <button class="btn btn-sm btn-outline-secondary px-3 py-2 rounded-3 text-light" onclick="window.location.reload()">
            <i class="mdi mdi-refresh fs-6"></i>
        </button>
    </div>
</div>

<!-- Primary Financial KPI Cards -->
<div class="row g-3 mb-4">
    <!-- 1. Gross Gaming Revenue (GGR) -->
    <div class="col-xl-3 col-md-6">
        <div class="glass-card p-4 h-100 position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-muted text-uppercase fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.05em;">Today's Platform GGR</span>
                <span class="badge <?php echo ($today_profit >= 0) ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'; ?> rounded-pill px-2">
                    <?php echo ($margin_percent >= 0 ? '+' : '') . $margin_percent; ?>% Margin
                </span>
            </div>
            <h2 class="font-outfit fw-bold <?php echo ($today_profit >= 0) ? 'text-success' : 'text-danger'; ?> mb-1">
                ₹<?php echo money_format_safe($today_profit); ?>
            </h2>
            <div class="text-muted small mt-2 d-flex align-items-center gap-2">
                <span>Bets: ₹<?php echo money_format_safe($today_bet); ?></span>
                <span>•</span>
                <span>Wins: ₹<?php echo money_format_safe($today_win); ?></span>
            </div>
            <div class="card-accent-bar" style="background: <?php echo ($today_profit >= 0) ? '#10b981' : '#ef4444'; ?>;"></div>
        </div>
    </div>

    <!-- 2. Today's Approved Deposits -->
    <div class="col-xl-3 col-md-6">
        <div class="glass-card p-4 h-100 position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-muted text-uppercase fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.05em;">Today's Inflow (Deposits)</span>
                <span class="badge bg-success-subtle text-success rounded-pill px-2"><?php echo $today_recharge_count; ?> Approved</span>
            </div>
            <h2 class="font-outfit fw-bold text-white mb-1">
                ₹<?php echo money_format_safe($today_recharge); ?>
            </h2>
            <div class="text-muted small mt-2 d-flex align-items-center justify-content-between">
                <span>Pending: <strong class="text-warning">₹<?php echo money_format_safe($pending_recharge); ?></strong> (<?php echo $pending_recharge_count; ?>)</span>
                <a href="deposit_update.php" class="text-indigo text-decoration-none fw-semibold">Review &rarr;</a>
            </div>
            <div class="card-accent-bar" style="background: #6366f1;"></div>
        </div>
    </div>

    <!-- 3. Today's Approved Withdrawals -->
    <div class="col-xl-3 col-md-6">
        <div class="glass-card p-4 h-100 position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-muted text-uppercase fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.05em;">Today's Outflow (Withdrawals)</span>
                <span class="badge bg-danger-subtle text-danger rounded-pill px-2"><?php echo $today_withdrawal_count; ?> Paid</span>
            </div>
            <h2 class="font-outfit fw-bold text-white mb-1">
                ₹<?php echo money_format_safe($today_withdrawal); ?>
            </h2>
            <div class="text-muted small mt-2 d-flex align-items-center justify-content-between">
                <span>Pending: <strong class="text-danger">₹<?php echo money_format_safe($withdrawal_requests); ?></strong> (<?php echo $withdrawal_requests_count; ?>)</span>
                <a href="manage_withdraw.php" class="text-indigo text-decoration-none fw-semibold">Review &rarr;</a>
            </div>
            <div class="card-accent-bar" style="background: #f59e0b;"></div>
        </div>
    </div>

    <!-- 4. Total Circulating Liquidity -->
    <div class="col-xl-3 col-md-6">
        <div class="glass-card p-4 h-100 position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-muted text-uppercase fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.05em;">Total Player Wallet Liability</span>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-2"><?php echo $total_users; ?> Players</span>
            </div>
            <h2 class="font-outfit fw-bold text-white mb-1">
                ₹<?php echo money_format_safe($user_balance); ?>
            </h2>
            <div class="text-muted small mt-2 d-flex align-items-center justify-content-between">
                <span>Today Joined: <strong class="text-success">+<?php echo $today_joins; ?></strong></span>
                <a href="manage_user.php" class="text-indigo text-decoration-none fw-semibold">Audit Wallets &rarr;</a>
            </div>
            <div class="card-accent-bar" style="background: #ec4899;"></div>
        </div>
    </div>
</div>

<!-- Real-Time Live Game Engines Ticker Bar -->
<div class="glass-card p-3 mb-4 border border-indigo border-opacity-20 bg-opacity-40" style="background: linear-gradient(90deg, rgba(99, 102, 241, 0.08) 0%, rgba(17, 24, 39, 0.8) 100%);">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="pulse-indicator"></span>
            <div>
                <span class="text-uppercase fw-bold text-indigo" style="font-size: 0.72rem; letter-spacing: 0.08em;">Live Game Engine</span>
                <div class="text-white fw-bold font-outfit" style="font-size: 1.05rem;">Active Rounds Monitor</div>
            </div>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-4">
            <!-- WinGo 1M -->
            <div class="d-flex align-items-center gap-2">
                <div class="badge bg-warning text-dark px-2 py-1">WinGo 1M</div>
                <div class="text-light small">Period: <code class="text-indigo fw-bold"><?php echo xss_escape($wingo_cur_period); ?></code></div>
                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-0">Running</span>
            </div>
            <!-- TRX 1M -->
            <div class="d-flex align-items-center gap-2">
                <div class="badge bg-primary px-2 py-1">TRX 1M</div>
                <div class="text-light small">Period: <code class="text-indigo fw-bold"><?php echo xss_escape($trx_cur_period); ?></code></div>
                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-0">Running</span>
            </div>
            <!-- Quick Outcome Controller Link -->
            <a href="maruhondisi_gellalu.php" class="btn btn-sm btn-outline-indigo px-3 py-1 text-indigo">
                <i class="mdi mdi-tune me-1"></i> Override Game Outcome
            </a>
        </div>
    </div>
</div>

<!-- Interactive Chart.js Visualizations -->
<div class="row g-3 mb-4">
    <!-- Financial Flow Line Chart -->
    <div class="col-lg-8">
        <div class="glass-card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 class="font-outfit fw-bold text-white mb-0">7-Day Financial Flow & Revenue Curve</h5>
                    <small class="text-muted">Daily approved deposits vs withdrawals vs platform net earnings</small>
                </div>
                <span class="badge bg-indigo-subtle text-indigo rounded-pill px-3 py-1" style="background: rgba(99, 102, 241, 0.15); color: #a5b4fc;">Live Sync</span>
            </div>
            <div style="height: 320px; position: relative;">
                <canvas id="financialFlowChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Game Turnover Share Donut Chart -->
    <div class="col-lg-4">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 class="font-outfit fw-bold text-white mb-0">Game Turnover Share</h5>
                    <small class="text-muted">Today's total bet pool distribution</small>
                </div>
            </div>
            <div style="height: 250px; position: relative;" class="my-auto">
                <canvas id="gameShareChart"></canvas>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary border-opacity-10 d-flex justify-content-around text-center" style="font-size: 0.8rem;">
                <div>
                    <span class="text-muted d-block">WinGo</span>
                    <strong class="text-warning">₹<?php echo money_format_safe($turnover_wingo); ?></strong>
                </div>
                <div>
                    <span class="text-muted d-block">K3 Dice</span>
                    <strong class="text-info">₹<?php echo money_format_safe($turnover_k3); ?></strong>
                </div>
                <div>
                    <span class="text-muted d-block">5D Lotto</span>
                    <strong class="text-danger">₹<?php echo money_format_safe($turnover_d5); ?></strong>
                </div>
                <div>
                    <span class="text-muted d-block">TRX Hash</span>
                    <strong class="text-primary">₹<?php echo money_format_safe($turnover_trx); ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Action Desks: Pending Deposits & Withdrawals (Split View) -->
<div class="row g-3">
    <!-- Recent Pending Deposits Desk -->
    <div class="col-lg-6">
        <div class="glass-card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="mdi mdi-arrow-down-bold-circle text-success fs-5"></i>
                    <h5 class="font-outfit fw-bold text-white mb-0">Pending Deposits Queue</h5>
                </div>
                <a href="deposit_update.php" class="btn btn-sm btn-outline-secondary text-light py-1 px-3">View All (<?php echo $pending_recharge_count; ?>)</a>
            </div>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0" style="background: transparent; font-size: 0.85rem;">
                    <thead>
                        <tr class="text-muted text-uppercase border-bottom border-secondary border-opacity-20" style="font-size: 0.72rem;">
                            <th>User ID</th>
                            <th>Amount</th>
                            <th>Reference / UTR</th>
                            <th>Time</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_deposits)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="mdi mdi-check-circle-outline fs-3 text-success d-block mb-1"></i>
                                    No pending deposits in queue.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recent_deposits as $dep): ?>
                                <tr>
                                    <td><strong class="text-white"><?php echo xss_escape($dep['balakedara']); ?></strong></td>
                                    <td class="text-success fw-bold">₹<?php echo money_format_safe($dep['motta']); ?></td>
                                    <td><code class="text-indigo"><?php echo xss_escape($dep['ullekha'] ?? $dep['dharavahi']); ?></code></td>
                                    <td><small class="text-muted"><?php echo date('H:i:s', strtotime($dep['dinankavannuracisi'])); ?></small></td>
                                    <td class="text-end">
                                        <a href="deposit_update.php" class="btn btn-sm btn-indigo py-0 px-2" style="font-size: 0.75rem;">Process</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Pending Withdrawals Desk -->
    <div class="col-lg-6">
        <div class="glass-card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="mdi mdi-arrow-up-bold-circle text-danger fs-5"></i>
                    <h5 class="font-outfit fw-bold text-white mb-0">Pending Withdrawals Queue</h5>
                </div>
                <a href="manage_withdraw.php" class="btn btn-sm btn-outline-secondary text-light py-1 px-3">View All (<?php echo $withdrawal_requests_count; ?>)</a>
            </div>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0" style="background: transparent; font-size: 0.85rem;">
                    <thead>
                        <tr class="text-muted text-uppercase border-bottom border-secondary border-opacity-20" style="font-size: 0.72rem;">
                            <th>Mobile</th>
                            <th>Amount</th>
                            <th>Order ID</th>
                            <th>Time</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_withdrawals)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="mdi mdi-check-circle-outline fs-3 text-success d-block mb-1"></i>
                                    No pending withdrawal requests.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recent_withdrawals as $wd): ?>
                                <tr>
                                    <td><strong class="text-white"><?php echo xss_escape($wd['mobile'] ?? 'User #'.$wd['balakedara']); ?></strong></td>
                                    <td class="text-warning fw-bold">₹<?php echo money_format_safe($wd['motta']); ?></td>
                                    <td><code class="text-indigo"><?php echo xss_escape($wd['dharavahi']); ?></code></td>
                                    <td><small class="text-muted"><?php echo date('H:i:s', strtotime($wd['dinankavannuracisi'])); ?></small></td>
                                    <td class="text-end">
                                        <a href="withdrawal-accept-reject.php?id=<?php echo $wd['shonu']; ?>" class="btn btn-sm btn-indigo py-0 px-2" style="font-size: 0.75rem;">Review</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.card-accent-bar {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 3px;
    border-radius: 0 0 12px 12px;
}
.pulse-indicator {
    width: 10px;
    height: 10px;
    background-color: #10b981;
    border-radius: 50%;
    box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    animation: pulse 1.6s infinite;
}
@keyframes pulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
}
</style>

<!-- Chart.js Execution Script -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Fetch 7-Day Financial Flow via AJAX
    fetch('api/chart-data.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderFlowChart(data.labels, data.deposits, data.withdrawals, data.profits);
            }
        })
        .catch(err => console.error("Error loading chart data: ", err));

    function renderFlowChart(labels, deposits, withdrawals, profits) {
        const ctxFlow = document.getElementById('financialFlowChart').getContext('2d');
        new Chart(ctxFlow, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Deposits (₹)',
                        data: deposits,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.08)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2,
                        pointBackgroundColor: '#10b981',
                        pointRadius: 4
                    },
                    {
                        label: 'Withdrawals (₹)',
                        data: withdrawals,
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245, 158, 11, 0.05)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2,
                        pointBackgroundColor: '#f59e0b',
                        pointRadius: 4
                    },
                    {
                        label: 'Net Profit (₹)',
                        data: profits,
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.05)',
                        borderDash: [5, 5],
                        fill: false,
                        tension: 0.35,
                        borderWidth: 2,
                        pointBackgroundColor: '#6366f1',
                        pointRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { color: '#9ca3af', font: { family: 'Inter', size: 12 }, usePointStyle: true }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(17, 24, 39, 0.95)',
                        titleColor: '#ffffff',
                        bodyColor: '#e5e7eb',
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1,
                        padding: 12
                    }
                },
                scales: {
                    x: {
                        ticks: { color: '#9ca3af', font: { family: 'Inter' } },
                        grid: { display: false }
                    },
                    y: {
                        ticks: {
                            color: '#9ca3af',
                            font: { family: 'Inter' },
                            callback: function(value) { return '₹' + value.toLocaleString(); }
                        },
                        grid: { color: 'rgba(255, 255, 255, 0.04)' }
                    }
                }
            }
        });
    }

    // 2. Render Game Turnover Donut Chart
    const ctxShare = document.getElementById('gameShareChart').getContext('2d');
    const wingoVal = <?php echo floatval($turnover_wingo); ?>;
    const k3Val    = <?php echo floatval($turnover_k3); ?>;
    const d5Val    = <?php echo floatval($turnover_d5); ?>;
    const trxVal   = <?php echo floatval($turnover_trx); ?>;
    
    // Default fallback values if no bets yet today
    const dataVals = (wingoVal + k3Val + d5Val + trxVal > 0) ? [wingoVal, k3Val, d5Val, trxVal] : [40, 25, 20, 15];

    new Chart(ctxShare, {
        type: 'doughnut',
        data: {
            labels: ['WinGo', 'K3 Dice', '5D Lotto', 'TRX Hash'],
            datasets: [{
                data: dataVals,
                backgroundColor: ['#f59e0b', '#06b6d4', '#ef4444', '#6366f1'],
                borderWidth: 2,
                borderColor: '#111827',
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#9ca3af', font: { family: 'Inter', size: 11 }, usePointStyle: true, padding: 12 }
                }
            }
        }
    });
});

// Audio Alert Engine
let audioAlertEnabled = localStorage.getItem('admin_audio_alert') !== 'false';
function updateAudioUI() {
    const text = document.getElementById('soundText');
    const icon = document.getElementById('soundIcon');
    if (audioAlertEnabled) {
        text.innerText = "Audio Alerts: ON";
        icon.className = "mdi mdi-volume-high fs-6 text-indigo";
    } else {
        text.innerText = "Audio Alerts: OFF";
        icon.className = "mdi mdi-volume-off fs-6 text-muted";
    }
}
function toggleAudioAlert() {
    audioAlertEnabled = !audioAlertEnabled;
    localStorage.setItem('admin_audio_alert', audioAlertEnabled);
    updateAudioUI();
}
updateAudioUI();

// Play Chime if pending recharges or withdrawals exist
<?php if ($pending_recharge_count > 0 || $withdrawal_requests_count > 0): ?>
if (audioAlertEnabled) {
    try {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(587.33, audioCtx.currentTime); // D5
        osc.frequency.setValueAtTime(880, audioCtx.currentTime + 0.15); // A5
        gain.gain.setValueAtTime(0.08, audioCtx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.4);
        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.start();
        osc.stop(audioCtx.currentTime + 0.4);
    } catch(e) {}
}
<?php endif; ?>
</script>
