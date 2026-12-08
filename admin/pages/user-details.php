<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}

$userid = intval($_GET['user'] ?? 0);
if ($userid <= 0) {
    echo '<div class="alert alert-danger">Invalid User ID provided.</div>';
    exit;
}

try {
    // Fetch User Info
    $stmt = $pdo->prepare("SELECT * FROM `shonu_subjects` WHERE `id` = ?");
    $stmt->execute([$userid]);
    $snum = $stmt->fetch();

    if (!$snum) {
        echo '<div class="alert alert-danger">User not found.</div>';
        exit;
    }

    $owncode = $snum['owncode'];

    // Fetch Wallet Balance
    $stmt = $pdo->prepare("SELECT motta FROM `shonu_kaichila` WHERE `balakedara` = ?");
    $stmt->execute([$userid]);
    $total_balance = safe_amount($stmt->fetch()['motta'] ?? 0);

    // Fetch Total Referral Count
    $stmt = $pdo->prepare("SELECT count(id) as total FROM `shonu_subjects` where code = ?");
    $stmt->execute([$owncode]);
    $total_refer = intval($stmt->fetch()['total'] ?? 0);

    // Fetch Total Bet Amounts
    $game_tables = [
        'bajikattuttate', 'bajikattuttate_drei', 'bajikattuttate_funf', 'bajikattuttate_zehn',
        'bajikattuttate_kemuru', 'bajikattuttate_kemuru_drei', 'bajikattuttate_kemuru_funf', 'bajikattuttate_kemuru_zehn',
        'bajikattuttate_aidudi', 'bajikattuttate_aidudi_drei', 'bajikattuttate_aidudi_funf', 'bajikattuttate_aidudi_zehn',
        'bajikattuttate_trx', 'bajikattuttate_trx3', 'bajikattuttate_trx5', 'bajikattuttate_trx10'
    ];
    
    $total_bet = 0.00;
    foreach ($game_tables as $table) {
        $stmt_bet = $pdo->prepare("SELECT sum(ketebida) as total FROM `$table` where byabaharkarta = ?");
        $stmt_bet->execute([$userid]);
        $total_bet += safe_amount($stmt_bet->fetch()['total'] ?? 0);
    }

    // Fetch Recharges (sthiti = 1)
    $stmt = $pdo->prepare("SELECT sum(motta) as total FROM `thevani` WHERE `sthiti` = '1' AND `balakedara` = ?");
    $stmt->execute([$userid]);
    $total_recharge = safe_amount($stmt->fetch()['total'] ?? 0);

    // Fetch Withdrawals (sthiti = 1)
    $stmt = $pdo->prepare("SELECT sum(motta) as total FROM `hintegedukolli` WHERE `sthiti` = 1 AND `balakedara` = ?");
    $stmt->execute([$userid]);
    $total_withdraw = safe_amount($stmt->fetch()['total'] ?? 0);

    // Fetch Gifts
    $stmt = $pdo->prepare("SELECT sum(price) as total FROM `hodike_balakedara` where userkani = ?");
    $stmt->execute([$userid]);
    $total_reward = safe_amount($stmt->fetch()['total'] ?? 0);

    // Fetch Level Commissions
    // Let's rewrite commission check using safe LIKE query or IN clauses
    $stmt_comm = $pdo->prepare("SELECT SUM(ayoga) as sumayoga FROM vyavahara WHERE balakedara = ? AND prakara LIKE 'LVLCOMM%'");
    $stmt_comm->execute([$userid]);
    $sumayoga = safe_amount($stmt_comm->fetch()['sumayoga'] ?? 0);

    // Records lists
    $stmt = $pdo->prepare("SELECT * FROM `shonu_subjects` where code = ? ORDER BY id DESC");
    $stmt->execute([$owncode]);
    $refer_records = $stmt->fetchAll();

    $stmt = $pdo->prepare("SELECT * FROM `thevani` WHERE `balakedara` = ? ORDER BY shonu DESC");
    $stmt->execute([$userid]);
    $deposit_records = $stmt->fetchAll();

    $stmt = $pdo->prepare("SELECT * FROM `hintegedukolli` where balakedara = ? ORDER BY shonu DESC");
    $stmt->execute([$userid]);
    $withdraw_records = $stmt->fetchAll();

    $stmt = $pdo->prepare("SELECT * FROM `hodike_balakedara` where userkani = ? ORDER BY shonu DESC");
    $stmt->execute([$userid]);
    $gift_records = $stmt->fetchAll();

} catch (\Exception $e) {
    error_log("Error in user-details page query: " . $e->getMessage());
    echo '<div class="alert alert-danger">Error querying user audit details.</div>';
    exit;
}
?>
<div class="row g-4 mb-4">
    <!-- User Profile Overview -->
    <div class="col-lg-6">
        <div class="glass-card p-4 h-100">
            <h5 class="font-outfit mb-4">Account Profile</h5>
            <div class="row g-3">
                <div class="col-sm-6 text-muted">User ID: <span class="text-light fw-semibold d-block fs-5"><?php echo $snum['id']; ?></span></div>
                <div class="col-sm-6 text-muted">Phone Number: <span class="text-light fw-semibold d-block fs-5"><?php echo xss_escape($snum['mobile']); ?></span></div>
                <div class="col-sm-6 text-muted">Referral Invitation Code: <span class="text-light fw-semibold d-block"><?php echo xss_escape($snum['owncode']); ?></span></div>
                <div class="col-sm-6 text-muted">Registration Date: <span class="text-light fw-semibold d-block"><?php echo date('jS M Y, g:i A', strtotime($snum['createdate'])); ?></span></div>
                <div class="col-sm-6 text-muted">IP Address: <span class="text-light fw-semibold d-block"><?php echo xss_escape($snum['ishonup'] ?? 'N/A'); ?></span></div>
            </div>
        </div>
    </div>
    
    <!-- Account Actions Form -->
    <div class="col-lg-6">
        <div class="glass-card p-4 h-100">
            <h5 class="font-outfit mb-3">Profile Settings</h5>
            
            <!-- Edit Password Form -->
            <form action="update_userpass.php" method="POST" autocomplete="off" class="mb-3">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <input type="hidden" name="user_id" value="<?php echo $snum['id']; ?>">
                <label class="form-label text-muted small fw-semibold">SET PLAYER PASSWORD</label>
                <div class="input-group">
                    <input type="text" name="resetpsw" class="form-control form-glass" placeholder="Enter new password" required>
                    <button type="submit" class="btn btn-indigo">Update Password</button>
                </div>
            </form>

            <!-- Edit Referer Code Form -->
            <form action="update_reffcode.php" method="POST" autocomplete="off" class="mb-3">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <input type="hidden" name="user_id" value="<?php echo $snum['id']; ?>">
                <label class="form-label text-muted small fw-semibold">REFERRED BY CODE (INVITE ID)</label>
                <div class="input-group">
                    <input type="text" name="referred_by" value="<?php echo xss_escape($snum['code']); ?>" class="form-control form-glass" required>
                    <button type="submit" class="btn btn-indigo">Update Referrer</button>
                </div>
            </form>

            <!-- Quick Wallet Adjuster Form -->
            <form id="quickWalletForm" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <input type="hidden" name="editid" value="<?php echo $snum['id']; ?>">
                <label class="form-label text-muted small fw-semibold">UPDATE WALLET BALANCE (CURRENT: ₹<?php echo money_format_safe($total_balance); ?>)</label>
                <div class="input-group">
                    <span class="input-group-text form-glass text-muted">₹</span>
                    <input type="number" step="0.01" name="amount" value="<?php echo $total_balance; ?>" class="form-control form-glass" required>
                    <button type="submit" class="btn btn-success"><i class="bi bi-wallet2 me-1"></i>Set Balance</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Financial Summary Grid -->
<div class="row g-3 mb-4">
    <div class="col-md-2 col-sm-4 col-6">
        <div class="glass-card p-3 text-center">
            <span class="text-muted small fw-medium">Wallet Balance</span>
            <h4 class="mt-2 mb-0 fw-bold">₹<?php echo money_format_safe($total_balance); ?></h4>
        </div>
    </div>
    <div class="col-md-2 col-sm-4 col-6">
        <div class="glass-card p-3 text-center">
            <span class="text-muted small fw-medium">Total Referrals</span>
            <h4 class="mt-2 mb-0 fw-bold"><?php echo $total_refer; ?></h4>
        </div>
    </div>
    <div class="col-md-2 col-sm-4 col-6">
        <div class="glass-card p-3 text-center">
            <span class="text-muted small fw-medium">Total Turnover</span>
            <h4 class="mt-2 mb-0 fw-bold">₹<?php echo money_format_safe($total_bet); ?></h4>
        </div>
    </div>
    <div class="col-md-2 col-sm-4 col-6">
        <div class="glass-card p-3 text-center">
            <span class="text-muted small fw-medium">Total Recharges</span>
            <h4 class="mt-2 mb-0 fw-bold text-success">₹<?php echo money_format_safe($total_recharge); ?></h4>
        </div>
    </div>
    <div class="col-md-2 col-sm-4 col-6">
        <div class="glass-card p-3 text-center">
            <span class="text-muted small fw-medium">Total Withdraws</span>
            <h4 class="mt-2 mb-0 fw-bold text-danger">₹<?php echo money_format_safe($total_withdraw); ?></h4>
        </div>
    </div>
    <div class="col-md-2 col-sm-4 col-6">
        <div class="glass-card p-3 text-center">
            <span class="text-muted small fw-medium">Commissions</span>
            <h4 class="mt-2 mb-0 fw-bold text-indigo">₹<?php echo money_format_safe($sumayoga); ?></h4>
        </div>
    </div>
</div>

<!-- Tabs: Records Details -->
<div class="glass-card p-4">
    <nav>
        <div class="nav nav-tabs border-secondary border-opacity-15 mb-3" id="nav-tab" role="tablist">
            <button class="nav-link active text-light bg-transparent border-0 border-bottom-active px-3 py-2" id="tab-refer-tab" data-bs-toggle="tab" data-bs-target="#tab-refer" type="button" role="tab">Referrals</button>
            <button class="nav-link text-muted bg-transparent border-0 px-3 py-2" id="tab-deposit-tab" data-bs-toggle="tab" data-bs-target="#tab-deposit" type="button" role="tab">Recharges</button>
            <button class="nav-link text-muted bg-transparent border-0 px-3 py-2" id="tab-withdraw-tab" data-bs-toggle="tab" data-bs-target="#tab-withdraw" type="button" role="tab">Withdrawals</button>
            <button class="nav-link text-muted bg-transparent border-0 px-3 py-2" id="tab-gift-tab" data-bs-toggle="tab" data-bs-target="#tab-gift" type="button" role="tab">Gift Codes</button>
            <button class="nav-link text-muted bg-transparent border-0 px-3 py-2" id="tab-game-tab" data-bs-toggle="tab" data-bs-target="#tab-game" type="button" role="tab">Bets History</button>
        </div>
    </nav>
    <div class="tab-content" id="nav-tabContent">
        <!-- Referral Tab -->
        <div class="tab-pane fade show active" id="tab-refer" role="tabpanel">
            <table class="table custom-table text-light align-middle datatable-init">
                <thead>
                    <tr>
                        <th>Join Date</th>
                        <th>User ID</th>
                        <th>Phone</th>
                        <th>IP Address</th>
                        <th>Total Recharges</th>
                        <th>Wallet Balance</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($refer_records as $item): ?>
                    <tr>
                        <td><?php echo $item['createdate']; ?></td>
                        <td><?php echo $item['id']; ?></td>
                        <td><?php echo xss_escape($item['mobile']); ?></td>
                        <td><?php echo xss_escape($item['ishonup'] ?? 'N/A'); ?></td>
                        <td>₹<?php 
                            $q_dep = $pdo->prepare("SELECT sum(motta) as total FROM `thevani` WHERE `sthiti` = '1' AND `balakedara` = ?");
                            $q_dep->execute([$item['id']]);
                            echo money_format_safe($q_dep->fetch()['total'] ?? 0);
                        ?></td>
                        <td>₹<?php 
                            $q_wal = $pdo->prepare("SELECT motta FROM `shonu_kaichila` WHERE `balakedara` = ?");
                            $q_wal->execute([$item['id']]);
                            echo money_format_safe($q_wal->fetch()['motta'] ?? 0);
                        ?></td>
                        <td>
                            <a href="user-details.php?user=<?php echo $item['id']; ?>" class="btn btn-indigo btn-sm py-1 px-2">View Profile</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Recharge Tab -->
        <div class="tab-pane fade" id="tab-deposit" role="tabpanel">
            <table class="table custom-table text-light align-middle datatable-init">
                <thead>
                    <tr>
                        <th>Updated At</th>
                        <th>UTR Reference ID</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($deposit_records as $item): ?>
                    <tr>
                        <td><?php echo $item['dinankavannuracisi']; ?></td>
                        <td><?php echo xss_escape($item['ullekha']); ?></td>
                        <td>₹<?php echo money_format_safe($item['motta']); ?></td>
                        <td>
                            <?php if ($item['sthiti'] == 1) echo '<span class="badge bg-success">Success</span>';
                                  elseif ($item['sthiti'] == 0) echo '<span class="badge bg-warning">Pending</span>';
                                  else echo '<span class="badge bg-danger">Rejected</span>'; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Withdrawal Tab -->
        <div class="tab-pane fade" id="tab-withdraw" role="tabpanel">
            <table class="table custom-table text-light align-middle datatable-init">
                <thead>
                    <tr>
                        <th>Updated At</th>
                        <th>Payout Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($withdraw_records as $item): ?>
                    <tr>
                        <td><?php echo $item['dinankavannuracisi']; ?></td>
                        <td>₹<?php echo money_format_safe($item['motta']); ?></td>
                        <td>
                            <?php if ($item['sthiti'] == 1) echo '<span class="badge bg-success">Success</span>';
                                  elseif ($item['sthiti'] == 0) echo '<span class="badge bg-warning">Pending</span>';
                                  else echo '<span class="badge bg-danger">Rejected</span>'; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Gifts Tab -->
        <div class="tab-pane fade" id="tab-gift" role="tabpanel">
            <table class="table custom-table text-light align-middle datatable-init">
                <thead>
                    <tr>
                        <th>Serial Reference</th>
                        <th>Claimed Amount</th>
                        <th>Time Claimed</th>
                        <th>Remark</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($gift_records as $item): ?>
                    <tr>
                        <td><?php echo xss_escape($item['serial'] ?? 'N/A'); ?></td>
                        <td>₹<?php echo money_format_safe($item['price']); ?></td>
                        <td><?php echo $item['shonu']; ?></td>
                        <td><?php echo xss_escape($item['remark'] ?? 'N/A'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Game Bets Tab -->
        <div class="tab-pane fade" id="tab-game" role="tabpanel">
            <table class="table custom-table text-light align-middle datatable-init">
                <thead>
                    <tr>
                        <th>Game Type</th>
                        <th>Period ID</th>
                        <th>Bet Amount</th>
                        <th>Result</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        $query = "
                            SELECT 'Wingo 30 Sec' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate_zehn WHERE byabaharkarta = ?
                            UNION ALL
                            SELECT 'Wingo 1 Min' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate WHERE byabaharkarta = ?
                            UNION ALL
                            SELECT 'Wingo 3 Min' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate_drei WHERE byabaharkarta = ?
                            UNION ALL
                            SELECT 'Wingo 5 Min' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate_funf WHERE byabaharkarta = ?
                            UNION ALL
                            SELECT 'K3 1 Min' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate_kemuru WHERE byabaharkarta = ?
                            UNION ALL
                            SELECT 'K3 3 Min' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate_kemuru_drei WHERE byabaharkarta = ?
                            UNION ALL
                            SELECT 'K3 5 Min' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate_kemuru_funf WHERE byabaharkarta = ?
                            UNION ALL
                            SELECT 'K3 10 Min' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate_kemuru_zehn WHERE byabaharkarta = ?
                            UNION ALL
                            SELECT '5D 1 Min' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate_aidudi WHERE byabaharkarta = ?
                            UNION ALL
                            SELECT '5D 3 Min' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate_aidudi_drei WHERE byabaharkarta = ?
                            UNION ALL
                            SELECT '5D 5 Min' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate_aidudi_funf WHERE byabaharkarta = ?
                            UNION ALL
                            SELECT '5D 10 Min' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate_aidudi_zehn WHERE byabaharkarta = ?
                            UNION ALL
                            SELECT 'TRX 1 Min' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate_trx WHERE byabaharkarta = ?
                            UNION ALL
                            SELECT 'TRX 3 Min' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate_trx3 WHERE byabaharkarta = ?
                            UNION ALL
                            SELECT 'TRX 5 Min' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate_trx5 WHERE byabaharkarta = ?
                            UNION ALL
                            SELECT 'TRX 10 Min' AS wingo_type, kalaparichaya, ketebida, phalaphala FROM bajikattuttate_trx10 WHERE byabaharkarta = ?
                        ";
                        $stmt_game = $pdo->prepare($query);
                        // Bind 16 parameters (one for each query in the UNION)
                        $bind_params = array_fill(0, 16, $userid);
                        $stmt_game->execute($bind_params);
                        
                        while ($imitator = $stmt_game->fetch()) {
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($imitator['wingo_type']); ?></td>
                                <td><?php echo htmlspecialchars($imitator['kalaparichaya']); ?></td>
                                <td>₹<?php echo money_format_safe($imitator['ketebida']); ?></td>
                                <td>
                                    <?php if ($imitator['phalaphala'] == "perte"): ?>
                                        <span class="badge bg-danger">LOSS</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">WIN</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php
                        }
                    } catch (\Exception $e) {
                        error_log("Error fetching user bet records UNION query: " . $e->getMessage());
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Initialize simple client-side paging tables
        $('.datatable-init').each(function() {
            $(this).DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": true,
                "ordering": false,
                "info": true,
                "autoWidth": true,
                "pageLength": 10,
                "dom": 'lrtip'
            });
        });
        
        // Handle theme text styling
        const tabEl = document.querySelectorAll('.nav-link');
        tabEl.forEach(function(el) {
            el.addEventListener('shown.bs.tab', function (event) {
                tabEl.forEach(t => {
                    t.classList.remove('text-light');
                    t.classList.add('text-muted');
                });
                event.target.classList.remove('text-muted');
                event.target.classList.add('text-light');
            });
        });

        // Handle Quick Wallet form submission
        $('#quickWalletForm').on('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "updatewalletNow.php",
                data: formData,
                contentType: false,
                cache: false,
                processData: false,
                success: function(resp) {
                    if (resp == 1) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Wallet Updated!',
                            text: 'Player balance has been successfully adjusted.',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', 'Failed to update wallet balance.', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Network or server error encountered.', 'error');
                }
            });
        });
    });
</script>
<style>
.border-bottom-active {
    border-bottom: 2px solid var(--accent-indigo) !important;
}
</style>
