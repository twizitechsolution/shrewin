<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}

// Fetch permissions using secure PDO statement
$stmt = $pdo->prepare("SELECT * FROM nirvahaka_shonu WHERE unohs = ?");
$stmt->execute([$_SESSION['unohs']]);
$salu = $stmt->fetch();

$dashboard   = $salu['dashboard'] ?? 1;
$wingomanager = $salu['wingomanager'] ?? 1;
$k3manager   = $salu['k3manager'] ?? 1;
$d5manager   = $salu['5dmanager'] ?? 1;
$finance     = $salu['finance'] ?? 1;
$managegame  = $salu['managegame'] ?? 1;
$support     = $salu['support'] ?? 1;

// Fetch Live Pending Counts for Badges
try {
    $stmt_pdep = $pdo->query("SELECT count(*) as total FROM thevani WHERE sthiti = '0' AND balakedara NOT IN (SELECT balakedara FROM `demo` WHERE `sthiti`='1')");
    $badge_pending_dep = intval($stmt_pdep->fetch()['total'] ?? 0);

    $stmt_pwd = $pdo->query("SELECT count(*) as total FROM hintegedukolli WHERE sthiti = '0' AND balakedara NOT IN (SELECT balakedara FROM `demo` WHERE `sthiti`='1')");
    $badge_pending_wd = intval($stmt_pwd->fetch()['total'] ?? 0);
} catch (\Exception $e) {
    $badge_pending_dep = 0;
    $badge_pending_wd = 0;
}

$curPage = basename($_SERVER['PHP_SELF']);
?>
<div class="admin-sidebar shadow-lg">
    <!-- Brand Info -->
    <div class="sidebar-brand-wrapper d-flex align-items-center justify-content-between px-4 py-3 border-bottom border-secondary border-opacity-10">
        <a href="dashboard.php" class="text-decoration-none d-flex align-items-center gap-2">
            <div class="brand-logo-icon rounded-3 d-flex align-items-center justify-content-center bg-indigo text-white fw-bold" style="width: 36px; height: 36px; background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);">
                D1
            </div>
            <div>
                <span class="fs-5 font-outfit fw-bold text-white tracking-wide">DRIM1</span>
                <span class="d-block text-indigo text-uppercase fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.1em; color: var(--accent-indigo);">Backoffice</span>
            </div>
        </a>
    </div>
    
    <!-- User Profile Short -->
    <div class="px-4 py-3 d-flex align-items-center border-bottom border-secondary border-opacity-10 bg-black bg-opacity-20">
        <div class="position-relative me-3">
            <img src="images/faces/face28.png" alt="profile" class="rounded-circle border border-indigo border-opacity-50" style="width: 40px; height: 40px; object-fit: cover;">
            <span class="position-absolute bottom-0 end-0 bg-success rounded-circle border border-dark" style="width: 10px; height: 10px;"></span>
        </div>
        <div class="sidebar-user-info overflow-hidden">
            <div class="fw-semibold text-light text-truncate" style="font-size: 0.9rem;" id="sidebarAdminName"><?php echo xss_escape($_SESSION['nirvahaka_hesaru'] ?? 'Master Admin'); ?></div>
            <div class="badge bg-indigo-subtle text-indigo rounded-pill px-2 py-0" style="font-size: 0.7rem; background: rgba(99, 102, 241, 0.15); color: #a5b4fc;">Super Administrator</div>
        </div>
    </div>
    
    <!-- Nav Items Container -->
    <div class="flex-grow-1 px-3 py-3" style="min-height: 0; overflow-y: auto; scrollbar-width: thin;">
        <ul class="nav flex-column gap-1">
            
            <!-- SECTION 1: CORE -->
            <li class="nav-section-title text-muted text-uppercase fw-semibold mt-1 mb-2 px-2" style="font-size: 0.68rem; letter-spacing: 0.08em; opacity: 0.6;">Core Operations</li>
            
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center justify-content-between rounded-3 px-3 py-2 <?php echo ($curPage === 'dashboard.php') ? 'active-menu' : 'hover-indigo'; ?>" href="dashboard.php">
                    <span class="d-flex align-items-center gap-2">
                        <i class="mdi mdi-view-dashboard-outline fs-5 text-indigo"></i>
                        <span class="fw-medium">Dashboard</span>
                    </span>
                    <span class="badge bg-success-subtle text-success rounded-pill" style="font-size: 0.65rem;">LIVE</span>
                </a>
            </li>

            <!-- SECTION 2: GAME ENGINES -->
            <?php if ($wingomanager == 1 || $k3manager == 1 || $d5manager == 1 || $managegame == 1): ?>
            <li class="nav-section-title text-muted text-uppercase fw-semibold mt-3 mb-2 px-2" style="font-size: 0.68rem; letter-spacing: 0.08em; opacity: 0.6;">Game Engine Management</li>
            
            <!-- WinGo Engine -->
            <?php if ($wingomanager == 1): ?>
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center justify-content-between rounded-3 px-3 py-2 hover-indigo" data-bs-toggle="collapse" href="#wingoCollapse" role="button" aria-expanded="<?php echo in_array($curPage, ['wingo10min.php', 'wingo1min.php', 'wingo3min.php', 'wingo5min.php']) ? 'true' : 'false'; ?>">
                    <span class="d-flex align-items-center gap-2">
                        <i class="mdi mdi-play-circle-outline fs-5 text-warning"></i>
                        <span class="fw-medium">WinGo Engine</span>
                    </span>
                    <i class="mdi mdi-chevron-down toggle-chevron fs-6"></i>
                </a>
                <div class="collapse px-2 <?php echo in_array($curPage, ['wingo10min.php', 'wingo1min.php', 'wingo3min.php', 'wingo5min.php']) ? 'show' : ''; ?>" id="wingoCollapse">
                    <ul class="nav flex-column gap-1 mt-1 border-start border-secondary border-opacity-20 ps-3">
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === 'wingo10min.php') ? 'text-indigo fw-bold' : ''; ?>" href="wingo10min.php">WinGo 30 Sec (Turbo)</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === 'wingo1min.php') ? 'text-indigo fw-bold' : ''; ?>" href="wingo1min.php">WinGo 1 Min</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === 'wingo3min.php') ? 'text-indigo fw-bold' : ''; ?>" href="wingo3min.php">WinGo 3 Min</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === 'wingo5min.php') ? 'text-indigo fw-bold' : ''; ?>" href="wingo5min.php">WinGo 5 Min</a></li>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

            <!-- K3 Dice Engine -->
            <?php if ($k3manager == 1): ?>
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center justify-content-between rounded-3 px-3 py-2 hover-indigo" data-bs-toggle="collapse" href="#k3Collapse" role="button" aria-expanded="<?php echo in_array($curPage, ['k31min.php', 'k33min.php', 'k35min.php', 'k310min.php']) ? 'true' : 'false'; ?>">
                    <span class="d-flex align-items-center gap-2">
                        <i class="mdi mdi-dice-5-outline fs-5 text-info"></i>
                        <span class="fw-medium">K3 Dice Engine</span>
                    </span>
                    <i class="mdi mdi-chevron-down toggle-chevron fs-6"></i>
                </a>
                <div class="collapse px-2 <?php echo in_array($curPage, ['k31min.php', 'k33min.php', 'k35min.php', 'k310min.php']) ? 'show' : ''; ?>" id="k3Collapse">
                    <ul class="nav flex-column gap-1 mt-1 border-start border-secondary border-opacity-20 ps-3">
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === 'k31min.php') ? 'text-indigo fw-bold' : ''; ?>" href="k31min.php">K3 1 Min</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === 'k33min.php') ? 'text-indigo fw-bold' : ''; ?>" href="k33min.php">K3 3 Min</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === 'k35min.php') ? 'text-indigo fw-bold' : ''; ?>" href="k35min.php">K3 5 Min</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === 'k310min.php') ? 'text-indigo fw-bold' : ''; ?>" href="k310min.php">K3 10 Min</a></li>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

            <!-- 5D Lottery Engine -->
            <?php if ($d5manager == 1): ?>
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center justify-content-between rounded-3 px-3 py-2 hover-indigo" data-bs-toggle="collapse" href="#d5Collapse" role="button" aria-expanded="<?php echo in_array($curPage, ['5d1min.php', '5d3min.php', '5d5min.php', '5d10min.php']) ? 'true' : 'false'; ?>">
                    <span class="d-flex align-items-center gap-2">
                        <i class="mdi mdi-ticket-percent-outline fs-5 text-danger"></i>
                        <span class="fw-medium">5D Lottery Engine</span>
                    </span>
                    <i class="mdi mdi-chevron-down toggle-chevron fs-6"></i>
                </a>
                <div class="collapse px-2 <?php echo in_array($curPage, ['5d1min.php', '5d3min.php', '5d5min.php', '5d10min.php']) ? 'show' : ''; ?>" id="d5Collapse">
                    <ul class="nav flex-column gap-1 mt-1 border-start border-secondary border-opacity-20 ps-3">
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === '5d1min.php') ? 'text-indigo fw-bold' : ''; ?>" href="5d1min.php">5D 1 Min</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === '5d3min.php') ? 'text-indigo fw-bold' : ''; ?>" href="5d3min.php">5D 3 Min</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === '5d5min.php') ? 'text-indigo fw-bold' : ''; ?>" href="5d5min.php">5D 5 Min</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === '5d10min.php') ? 'text-indigo fw-bold' : ''; ?>" href="5d10min.php">5D 10 Min</a></li>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

            <!-- TRX Hash Engine -->
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center justify-content-between rounded-3 px-3 py-2 hover-indigo" data-bs-toggle="collapse" href="#trxCollapse" role="button" aria-expanded="<?php echo in_array($curPage, ['trx1min.php', 'trx3min.php', 'trx5min.php', 'trx10min.php']) ? 'true' : 'false'; ?>">
                    <span class="d-flex align-items-center gap-2">
                        <i class="mdi mdi-bitcoin fs-5 text-primary"></i>
                        <span class="fw-medium">TRX Hash Engine</span>
                    </span>
                    <i class="mdi mdi-chevron-down toggle-chevron fs-6"></i>
                </a>
                <div class="collapse px-2 <?php echo in_array($curPage, ['trx1min.php', 'trx3min.php', 'trx5min.php', 'trx10min.php']) ? 'show' : ''; ?>" id="trxCollapse">
                    <ul class="nav flex-column gap-1 mt-1 border-start border-secondary border-opacity-20 ps-3">
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === 'trx1min.php') ? 'text-indigo fw-bold' : ''; ?>" href="trx1min.php">TRX 1 Min</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === 'trx3min.php') ? 'text-indigo fw-bold' : ''; ?>" href="trx3min.php">TRX 3 Min</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === 'trx5min.php') ? 'text-indigo fw-bold' : ''; ?>" href="trx5min.php">TRX 5 Min</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1 <?php echo ($curPage === 'trx10min.php') ? 'text-indigo fw-bold' : ''; ?>" href="trx10min.php">TRX 10 Min</a></li>
                    </ul>
                </div>
            </li>

            <!-- Game Risk & Result Override -->
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center justify-content-between rounded-3 px-3 py-2 <?php echo in_array($curPage, ['maruhondisi_gellalu.php', 'manage_bet.php', 'banbybet.php']) ? 'active-menu' : 'hover-indigo'; ?>" data-bs-toggle="collapse" href="#gameControlsCollapse" role="button">
                    <span class="d-flex align-items-center gap-2">
                        <i class="mdi mdi-shield-crown-outline fs-5 text-success"></i>
                        <span class="fw-medium">Outcome & Controls</span>
                    </span>
                    <i class="mdi mdi-chevron-down toggle-chevron fs-6"></i>
                </a>
                <div class="collapse px-2 <?php echo in_array($curPage, ['maruhondisi_gellalu.php', 'manage_bet.php', 'banbybet.php']) ? 'show' : ''; ?>" id="gameControlsCollapse">
                    <ul class="nav flex-column gap-1 mt-1 border-start border-secondary border-opacity-20 ps-3">
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="maruhondisi_gellalu.php">1-Click Result Override</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="manage_bet.php">Hedging Bets Audit</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="banbybet.php">Betting Risk Banning</a></li>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

            <!-- SECTION 3: FINANCIAL OPERATIONS -->
            <?php if ($finance == 1): ?>
            <li class="nav-section-title text-muted text-uppercase fw-semibold mt-3 mb-2 px-2" style="font-size: 0.68rem; letter-spacing: 0.08em; opacity: 0.6;">Financial Desk</li>
            
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center justify-content-between rounded-3 px-3 py-2 <?php echo ($curPage === 'deposit_update.php') ? 'active-menu' : 'hover-indigo'; ?>" href="deposit_update.php">
                    <span class="d-flex align-items-center gap-2">
                        <i class="mdi mdi-arrow-down-bold-circle-outline fs-5 text-success"></i>
                        <span class="fw-medium">Deposit Queue</span>
                    </span>
                    <?php if ($badge_pending_dep > 0): ?>
                        <span class="badge bg-warning text-dark rounded-pill fw-bold" style="font-size: 0.72rem;"><?php echo $badge_pending_dep; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center justify-content-between rounded-3 px-3 py-2 <?php echo ($curPage === 'watchpay_settings.php') ? 'active-menu' : 'hover-indigo'; ?>" href="watchpay_settings.php">
                    <span class="d-flex align-items-center gap-2">
                        <i class="mdi mdi-shield-check-outline fs-5 text-info"></i>
                        <span class="fw-medium">WatchPay Gateway</span>
                    </span>
                    <span class="badge bg-info-subtle text-info rounded-pill" style="font-size: 0.65rem;">AUTO</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center justify-content-between rounded-3 px-3 py-2 <?php echo ($curPage === 'manage_withdraw.php') ? 'active-menu' : 'hover-indigo'; ?>" href="manage_withdraw.php">
                    <span class="d-flex align-items-center gap-2">
                        <i class="mdi mdi-arrow-up-bold-circle-outline fs-5 text-danger"></i>
                        <span class="fw-medium">Withdrawal Queue</span>
                    </span>
                    <?php if ($badge_pending_wd > 0): ?>
                        <span class="badge bg-danger rounded-pill fw-bold" style="font-size: 0.72rem;"><?php echo $badge_pending_wd; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center justify-content-between rounded-3 px-3 py-2 hover-indigo" data-bs-toggle="collapse" href="#finHistoryCollapse" role="button">
                    <span class="d-flex align-items-center gap-2">
                        <i class="mdi mdi-clipboard-text-clock-outline fs-5 text-info"></i>
                        <span class="fw-medium">Transaction Records</span>
                    </span>
                    <i class="mdi mdi-chevron-down toggle-chevron fs-6"></i>
                </a>
                <div class="collapse px-2 <?php echo in_array($curPage, ['withdraw_accept_list.php', 'withdraw_reject_list.php', 'manage_gateway_withdraw.php']) ? 'show' : ''; ?>" id="finHistoryCollapse">
                    <ul class="nav flex-column gap-1 mt-1 border-start border-secondary border-opacity-20 ps-3">
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="withdraw_accept_list.php">Approved Withdrawals</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="withdraw_reject_list.php">Rejected Withdrawals</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="manage_gateway_withdraw.php">Gateway Auto-Payouts</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center justify-content-between rounded-3 px-3 py-2 hover-indigo" data-bs-toggle="collapse" href="#paymentSettingsCollapse" role="button">
                    <span class="d-flex align-items-center gap-2">
                        <i class="mdi mdi-credit-card-settings-outline fs-5 text-muted"></i>
                        <span class="fw-medium">Payment Channels</span>
                    </span>
                    <i class="mdi mdi-chevron-down toggle-chevron fs-6"></i>
                </a>
                <div class="collapse px-2 <?php echo in_array($curPage, ['addupi.php', 'addupiimg.php', 'addusdt.php', 'addimgusdt_2.php']) ? 'show' : ''; ?>" id="paymentSettingsCollapse">
                    <ul class="nav flex-column gap-1 mt-1 border-start border-secondary border-opacity-20 ps-3">
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="addupi.php">Manage UPI IDs</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="addupiimg.php">UPI Dynamic QR Codes</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="addusdt.php">USDT TRC20 Wallets</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="addimgusdt_2.php">USDT Deposit QRs</a></li>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

            <!-- SECTION 4: PLAYERS & USERS -->
            <li class="nav-section-title text-muted text-uppercase fw-semibold mt-3 mb-2 px-2" style="font-size: 0.68rem; letter-spacing: 0.08em; opacity: 0.6;">Player Operations</li>
            
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center justify-content-between rounded-3 px-3 py-2 <?php echo ($curPage === 'manage_user.php') ? 'active-menu' : 'hover-indigo'; ?>" href="manage_user.php">
                    <span class="d-flex align-items-center gap-2">
                        <i class="mdi mdi-account-group-outline fs-5 text-primary"></i>
                        <span class="fw-medium">All Players</span>
                    </span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center justify-content-between rounded-3 px-3 py-2 hover-indigo" data-bs-toggle="collapse" href="#playerSecurityCollapse" role="button">
                    <span class="d-flex align-items-center gap-2">
                        <i class="mdi mdi-account-shield-outline fs-5 text-warning"></i>
                        <span class="fw-medium">Security & Limits</span>
                    </span>
                    <i class="mdi mdi-chevron-down toggle-chevron fs-6"></i>
                </a>
                <div class="collapse px-2 <?php echo in_array($curPage, ['manage_bankcard.php', 'autobanuser.php', 'demouser.php']) ? 'show' : ''; ?>" id="playerSecurityCollapse">
                    <ul class="nav flex-column gap-1 mt-1 border-start border-secondary border-opacity-20 ps-3">
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="manage_bankcard.php">Modify Player Bank Cards</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="autobanuser.php">IP Monitor & Ban List</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="demouser.php">Demo / Test Accounts</a></li>
                    </ul>
                </div>
            </li>

            <!-- SECTION 5: AGENTS & COMMISSIONS -->
            <li class="nav-section-title text-muted text-uppercase fw-semibold mt-3 mb-2 px-2" style="font-size: 0.68rem; letter-spacing: 0.08em; opacity: 0.6;">Agents & Affiliates</li>
            
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center justify-content-between rounded-3 px-3 py-2 hover-indigo" data-bs-toggle="collapse" href="#agentCollapse" role="button">
                    <span class="d-flex align-items-center gap-2">
                        <i class="mdi mdi-sitemap fs-5 text-info"></i>
                        <span class="fw-medium">Affiliate Network</span>
                    </span>
                    <i class="mdi mdi-chevron-down toggle-chevron fs-6"></i>
                </a>
                <div class="collapse px-2 <?php echo in_array($curPage, ['manage_agent_users.php', 'manage_salary.php', 'userbonus.php']) ? 'show' : ''; ?>" id="agentCollapse">
                    <ul class="nav flex-column gap-1 mt-1 border-start border-secondary border-opacity-20 ps-3">
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="manage_agent_users.php">Referral Hierarchy</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="manage_salary.php">Daily Agent Salary Desk</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="userbonus.php">Commission & Bonus Setup</a></li>
                    </ul>
                </div>
            </li>

            <!-- SECTION 6: MARKETING & SUPPORT -->
            <li class="nav-section-title text-muted text-uppercase fw-semibold mt-3 mb-2 px-2" style="font-size: 0.68rem; letter-spacing: 0.08em; opacity: 0.6;">Marketing & Helpdesk</li>
            
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center gap-2 rounded-3 px-3 py-2 <?php echo ($curPage === 'addgiftcode.php') ? 'active-menu' : 'hover-indigo'; ?>" href="addgiftcode.php">
                    <i class="mdi mdi-gift-outline fs-5 text-danger"></i>
                    <span class="fw-medium">Gift Code Vouchers</span>
                </a>
            </li>

            <?php if ($support == 1): ?>
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center justify-content-between rounded-3 px-3 py-2 hover-indigo" data-bs-toggle="collapse" href="#supportCollapse" role="button">
                    <span class="d-flex align-items-center gap-2">
                        <i class="mdi mdi-headset fs-5 text-success"></i>
                        <span class="fw-medium">Player Support Tickets</span>
                    </span>
                    <i class="mdi mdi-chevron-down toggle-chevron fs-6"></i>
                </a>
                <div class="collapse px-2 <?php echo in_array($curPage, ['deposite.php', 'withprob.php', 'ifscm.php', 'gamep.php']) ? 'show' : ''; ?>" id="supportCollapse">
                    <ul class="nav flex-column gap-1 mt-1 border-start border-secondary border-opacity-20 ps-3">
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="deposite.php">Deposit Inquiries</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="withprob.php">Withdrawal Inquiries</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="ifscm.php">IFSC Corrections</a></li>
                        <li class="nav-item"><a class="nav-link text-muted py-1" href="gamep.php">Betting Complaints</a></li>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

            <!-- SECTION 7: SYSTEM & ACCESS -->
            <li class="nav-section-title text-muted text-uppercase fw-semibold mt-3 mb-2 px-2" style="font-size: 0.68rem; letter-spacing: 0.08em; opacity: 0.6;">System & Security</li>
            
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center gap-2 rounded-3 px-3 py-2 <?php echo ($curPage === 'addadmin.php') ? 'active-menu' : 'hover-indigo'; ?>" href="addadmin.php">
                    <i class="mdi mdi-shield-account-outline fs-5 text-secondary"></i>
                    <span class="fw-medium">Sub-Admins & Roles</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center gap-2 rounded-3 px-3 py-2 <?php echo ($curPage === 'adminpass.php') ? 'active-menu' : 'hover-indigo'; ?>" href="adminpass.php">
                    <i class="mdi mdi-lock-reset fs-5 text-secondary"></i>
                    <span class="fw-medium">Security Password</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center gap-2 rounded-3 px-3 py-2 <?php echo ($curPage === 'addtelegram.php') ? 'active-menu' : 'hover-indigo'; ?>" href="addtelegram.php">
                    <i class="mdi mdi-send fs-5 text-info"></i>
                    <span class="fw-medium">Telegram Channel</span>
                </a>
            </li>

            <li class="nav-item mt-3 mb-2">
                <a class="nav-link text-danger d-flex align-items-center gap-2 rounded-3 px-3 py-2 bg-danger bg-opacity-10 hover-danger" href="logout.php">
                    <i class="mdi mdi-power fs-5 text-danger"></i>
                    <span class="fw-bold">Sign Out</span>
                </a>
            </li>

        </ul>
    </div>
</div>

<style>
.active-menu {
    background: linear-gradient(90deg, rgba(99, 102, 241, 0.25) 0%, rgba(99, 102, 241, 0.08) 100%) !important;
    border-left: 3px solid var(--accent-indigo);
    color: #ffffff !important;
    font-weight: 600;
}
.hover-indigo {
    transition: all 0.2s ease;
}
.hover-indigo:hover {
    background-color: rgba(99, 102, 241, 0.12);
    color: #ffffff !important;
    transform: translateX(3px);
}
.hover-danger:hover {
    background-color: rgba(239, 68, 68, 0.2) !important;
}
.toggle-chevron {
    transition: transform 0.25s ease;
}
.nav-link[aria-expanded="true"] .toggle-chevron {
    transform: rotate(180deg);
}
.nav-section-title {
    user-select: none;
}
</style>
