<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}
?>
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4">Manage Daily Salary Payouts</h5>
            
            <div class="table-responsive">
                <table id="salaryTable" class="table custom-table text-light align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>Cust ID</th>
                            <th>Direct Deposit (₹)</th>
                            <th>Team Deposit (₹)</th>
                            <th>Direct Bet (₹)</th>
                            <th>Team Bet (₹)</th>         
                            <th>No. of Betters</th>
                            <th>Direct Withdraw (₹)</th>
                            <th>Team Withdraw (₹)</th>
                            <th>P/L Report (₹)</th>
                            <th>Salary (₹)</th>
                            <th>Action Controls</th>
                        </tr>
                    </thead>
                    <tbody>							
                        <?php 
                        try {
                            $query = $pdo->prepare("
                                SELECT userid, salary 
                                FROM `dailysalary` 
                                WHERE salary > 0 
                                  AND `createdate` BETWEEN ? AND ? 
                                  AND status = 0 
                                ORDER BY macau DESC
                            ");
                            $query->execute([$startDate, $endDate]);
                            
                            while ($row = $query->fetch()) {
                                $userid = intval($row['userid']);
                                $salary_amount = floatval($row['salary']);
                                
                                // Fetch mobile & owncode
                                $stmt_sub = $pdo->prepare("SELECT id, owncode FROM `shonu_subjects` WHERE id = ?");
                                $stmt_sub->execute([$userid]);
                                $sub = $stmt_sub->fetch();
                                
                                if (!$sub) continue;
                                $owncode = $sub['owncode'];
                                $mobile = $sub['id'];

                                // Direct Deposit (Today)
                                $stmt_dir_dep = $pdo->prepare("SELECT SUM(motta) as total FROM thevani WHERE balakedara = ? AND `sthiti`='1' AND DATE(`dinankavannuracisi`) = DATE(?)");
                                $stmt_dir_dep->execute([$userid, $newDate]);
                                $dir_dep = floatval($stmt_dir_dep->fetch()['total'] ?? 0);

                                // Team Deposit (Today)
                                $stmt_team_dep = $pdo->prepare("SELECT SUM(motta) as total FROM thevani WHERE balakedara IN (SELECT id FROM shonu_subjects WHERE code = ?) AND `sthiti`='1' AND DATE(`dinankavannuracisi`) = DATE(?)");
                                $stmt_team_dep->execute([$owncode, $newDate]);
                                $team_dep = floatval($stmt_team_dep->fetch()['total'] ?? 0);

                                // Calculate Direct Bet
                                $direct_bet = 0.00;
                                $bet_tables = [
                                    'bajikattuttate', 'bajikattuttate_drei', 'bajikattuttate_funf', 'bajikattuttate_zehn',
                                    'bajikattuttate_aidudi', 'bajikattuttate_aidudi_drei', 'bajikattuttate_aidudi_funf', 'bajikattuttate_aidudi_zehn',
                                    'bajikattuttate_kemuru', 'bajikattuttate_kemuru_drei', 'bajikattuttate_kemuru_funf', 'bajikattuttate_kemuru_zehn',
                                    'bajikattuttate_trx', 'bajikattuttate_trx3', 'bajikattuttate_trx5', 'bajikattuttate_trx10'
                                ];
                                foreach ($bet_tables as $tbl) {
                                    $q_bet = $pdo->prepare("SELECT SUM(ketebida) as total FROM `$tbl` WHERE `byabaharkarta` = ? AND DATE(`tiarikala`) = DATE(?)");
                                    $q_bet->execute([$userid, $newDate]);
                                    $direct_bet += floatval($q_bet->fetch()['total'] ?? 0);
                                }
                                
                                // Crash direct bet
                                $q_crash = $pdo->prepare("SELECT SUM(amount) as total FROM `crashbetrecord` WHERE `username` = ? AND DATE(`time`) = DATE(?)");
                                $q_crash->execute([$mobile, $newDate]);
                                $direct_bet += floatval($q_crash->fetch()['total'] ?? 0);

                                // Calculate Team Bet
                                $team_bet = 0.00;
                                foreach ($bet_tables as $tbl) {
                                    $q_bet = $pdo->prepare("SELECT SUM(ketebida) as total FROM `$tbl` WHERE `byabaharkarta` IN (SELECT id FROM shonu_subjects WHERE code = ?) AND DATE(`tiarikala`) = DATE(?)");
                                    $q_bet->execute([$owncode, $newDate]);
                                    $team_bet += floatval($q_bet->fetch()['total'] ?? 0);
                                }
                                
                                // Crash team bet
                                $q_crash_team = $pdo->prepare("SELECT SUM(amount) as total FROM `crashbetrecord` WHERE `username` IN (SELECT mobile FROM shonu_subjects WHERE code = ?) AND DATE(`time`) = DATE(?)");
                                $q_crash_team->execute([$owncode, $newDate]);
                                $team_bet += floatval($q_crash_team->fetch()['total'] ?? 0);

                                // Direct betters count
                                $direct_betters = 0;
                                foreach ($bet_tables as $tbl) {
                                    $q_betters = $pdo->prepare("SELECT COUNT(DISTINCT `byabaharkarta`) as cnt FROM `$tbl` WHERE `byabaharkarta` IN (SELECT id FROM shonu_subjects WHERE code = ?) AND DATE(`tiarikala`) = DATE(?)");
                                    $q_betters->execute([$owncode, $newDate]);
                                    $direct_betters += intval($q_betters->fetch()['cnt'] ?? 0);
                                }
                                
                                // Crash direct betters
                                $q_crash_betters = $pdo->prepare("SELECT COUNT(DISTINCT `username`) as cnt FROM `crashbetrecord` WHERE `username` IN (SELECT mobile FROM shonu_subjects WHERE code = ?) AND DATE(`time`) = DATE(?)");
                                $q_crash_betters->execute([$owncode, $newDate]);
                                $direct_betters += intval($q_crash_betters->fetch()['cnt'] ?? 0);

                                // Direct Withdraw
                                $stmt_dir_with = $pdo->prepare("SELECT SUM(motta) as total FROM hintegedukolli WHERE balakedara = ? AND `sthiti`='1' AND DATE(`dinankavannuracisi`) = DATE(?)");
                                $stmt_dir_with->execute([$userid, $newDate]);
                                $dir_with = floatval($stmt_dir_with->fetch()['total'] ?? 0);

                                // Team Withdraw
                                $stmt_team_with = $pdo->prepare("SELECT SUM(motta) as total FROM hintegedukolli WHERE balakedara IN (SELECT id FROM shonu_subjects WHERE code = ?) AND `sthiti`='1' AND DATE(`dinankavannuracisi`) = DATE(?)");
                                $stmt_team_with->execute([$owncode, $newDate]);
                                $team_with = floatval($stmt_team_with->fetch()['total'] ?? 0);

                                // Profit & Loss report (Winning amount)
                                $direct_wins = 0.00;
                                foreach ($bet_tables as $tbl) {
                                    $q_win = $pdo->prepare("SELECT SUM(ketebida) as total FROM `$tbl` WHERE `byabaharkarta` IN (SELECT id FROM shonu_subjects WHERE code = ?) AND DATE(`tiarikala`) = DATE(?) AND `phalaphala` = 'gagner'");
                                    $q_win->execute([$owncode, $newDate]);
                                    $direct_wins += floatval($q_win->fetch()['total'] ?? 0);
                                }
                                
                                // Crash wins
                                $q_crash_wins = $pdo->prepare("SELECT SUM(amount) as total FROM `crashbetrecord` WHERE `username` IN (SELECT mobile FROM shonu_subjects WHERE code = ?) AND DATE(`time`) = DATE(?) AND `status` = 'success'");
                                $q_crash_wins->execute([$owncode, $newDate]);
                                $direct_wins += floatval($q_crash_wins->fetch()['total'] ?? 0);

                                $pl_report = $team_bet - $direct_wins;
                                ?>
                                <tr class="row-salary-<?php echo $userid; ?>">
                                    <td><strong><?php echo $mobile; ?></strong></td>
                                    <td>₹<?php echo money_format_safe($dir_dep); ?></td>
                                    <td>₹<?php echo money_format_safe($team_dep); ?></td>
                                    <td>₹<?php echo money_format_safe($direct_bet); ?></td>
                                    <td>₹<?php echo money_format_safe($team_bet); ?></td>
                                    <td><?php echo $direct_betters; ?></td>
                                    <td>₹<?php echo money_format_safe($dir_with); ?></td>
                                    <td>₹<?php echo money_format_safe($team_with); ?></td>
                                    <td class="<?php echo ($pl_report >= 0) ? 'text-success' : 'text-danger'; ?>">
                                        ₹<?php echo money_format_safe($pl_report); ?>
                                    </td>
                                    <td>
                                        <span class="text-warning fw-bold">₹<?php echo money_format_safe($salary_amount); ?></span>
                                        <button class="btn btn-sm btn-link text-indigo p-0 ms-2" onclick="editSalaryAmount(<?php echo $userid; ?>, '<?php echo $mobile; ?>', <?php echo $salary_amount; ?>)">
                                            <i class="mdi mdi-pencil"></i>
                                        </button>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-sm btn-indigo" onclick="approveSalary(<?php echo $userid; ?>, '<?php echo $mobile; ?>', <?php echo $salary_amount; ?>)">Pay</button>
                                            <button class="btn btn-sm btn-outline-danger" onclick="rejectSalary(<?php echo $userid; ?>, '<?php echo $mobile; ?>', <?php echo $salary_amount; ?>)">Reject</button>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                            }
                        } catch (\Exception $e) {
                            error_log("Error loading salary table: " . $e->getMessage());
                            echo "<tr><td colspan='11' class='text-center text-danger'>System error loading daily salaries.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Edit Salary Amount -->
<div id="editSalaryModal" class="modal fade" role="dialog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content bg-dark border border-secondary border-opacity-15 text-light" style="border-radius: 12px; backdrop-filter: blur(16px);">
            <div class="modal-header border-bottom border-secondary border-opacity-10">
                <h5 class="modal-title font-outfit" id="editSalaryTitle">Edit Salary Amount</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editSalaryForm" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <input type="hidden" id="editid" name="editid">
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label for="amount" class="form-label text-muted small fw-semibold">SALARY VALUE (₹)</label>
                        <input class="form-control form-glass" id="amount" name="amount" type="number" step="0.01" required>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary border-opacity-10">
                    <button type="button" class="btn btn-secondary py-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-indigo py-2 px-4">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        $('#salaryTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "pageLength": 25
        });

        // Handle Edit Salary Form Submit
        $("#editSalaryForm").on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                type: "POST",
                url: "updatesalaryNow.php",
                data: $(this).serialize(),
                success: function (response) {
                    if (response == 1) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated!',
                            text: 'Salary amount has been adjusted.',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Failed', 'Database update failed.', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Error', 'Network or request error.', 'error');
                }
            });
        });
    });

    function editSalaryAmount(id, mobile, balance) {
        $('#editSalaryModal').modal('show');
        $('#editSalaryTitle').html(`Change Amount<br><small class="text-muted">User ID: ${mobile}</small>`);
        $('#amount').val(balance);
        $('#editid').val(id);
    }

    function approveSalary(id, mobile, balance) {
        Swal.fire({
            title: 'Approve & Pay Salary?',
            html: `Are you sure you want to credit <strong>₹${balance}</strong> to User ID <strong>${mobile}</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#6366f1',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Pay Salary'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "updatewalbalNow.php",
                    data: {
                        editid: id,
                        amount: balance,
                        csrf_token: "<?php echo generate_csrf_token(); ?>"
                    },
                    success: function (response) {
                        if (response == 1) {
                            Swal.fire('Paid!', 'Salary paid and wallet updated.', 'success').then(() => {
                                $('.row-salary-' + id).fadeOut('slow', function() {
                                    $(this).remove();
                                });
                            });
                        } else {
                            Swal.fire('Failed', 'Database processing error occurred.', 'error');
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'Network or server error.', 'error');
                    }
                });
            }
        });
    }

    function rejectSalary(id, mobile, balance) {
        Swal.fire({
            title: 'Reject & Delete Salary?',
            html: `Are you sure you want to reject salary of <strong>₹${balance}</strong> for User ID <strong>${mobile}</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Reject!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "rejectTransaction.php",
                    data: {
                        rejectid: id,
                        mobile: mobile,
                        amount: balance,
                        csrf_token: "<?php echo generate_csrf_token(); ?>"
                    },
                    success: function (response) {
                        if (response == 1) {
                            Swal.fire('Rejected!', 'Salary request deleted successfully.', 'success').then(() => {
                                $('.row-salary-' + id).fadeOut('slow', function() {
                                    $(this).remove();
                                });
                            });
                        } else {
                            Swal.fire('Failed', 'Could not delete the request.', 'error');
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'Connection failed.', 'error');
                    }
                });
            }
        });
    }
</script>
