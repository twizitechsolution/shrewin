<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}
?>
<div class="row g-4 mb-4">
    <!-- Pending Deposits Section -->
    <div class="col-12">
        <div class="glass-card p-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h5 class="font-outfit m-0">Pending Deposit Approvals</h5>
                <a href="watchpay_settings.php" class="btn btn-sm btn-outline-info">
                    <i class="bi bi-gear me-1"></i>WatchPay Gateway Settings
                </a>
            </div>
            <div class="alert alert-info py-2 small mb-4">
                <i class="bi bi-shield-lock me-1"></i>
                Manual deposit Approve/Reject is <strong>disabled</strong> (automated WatchPay gateway verification only).
            </div>
            
            <div class="table-responsive">
                <table id="pendingDepositsTable" class="table custom-table text-light align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User ID</th>
                            <th>Mobile</th>
                            <th>Reference Number</th>
                            <th>Amount (₹)</th>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Action Controls</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            $sqq = $pdo->query("SELECT * FROM `thevani` WHERE `sthiti` = '0' ORDER BY `shonu` DESC");
                            $i = 0;
                            while ($row = $sqq->fetch()) {
                                $i++;
                                ?>
                                <tr class="row-deposit-<?php echo $row['shonu']; ?>">
                                    <td><?php echo $i; ?></td>
                                    <td>
                                        <a href="user-details.php?user=<?php echo $row['balakedara']; ?>" class="fw-bold text-light text-decoration-none" title="View Player Profile">
                                            User #<?php echo xss_escape($row['balakedara']); ?> <i class="bi bi-box-arrow-up-right ms-1 text-muted" style="font-size: 10px;"></i>
                                        </a>
                                    </td>
                                    <td><?php echo xss_escape($row['duravani']); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <code class="text-indigo font-monospace fw-semibold"><?php echo xss_escape($row['ullekha']); ?></code>
                                            <button class="btn btn-xs btn-link text-muted p-0" onclick="copyUtr('<?php echo xss_escape($row['ullekha']); ?>')" title="Copy UTR"><i class="bi bi-clipboard"></i></button>
                                        </div>
                                    </td>
                                    <td class="text-success fw-bold fs-6">₹<?php echo money_format_safe($row['motta']); ?></td>
                                    <td><small class="text-muted font-monospace"><?php echo xss_escape($row['dharavahi']); ?></small></td>
                                    <td><small class="text-muted"><?php echo xss_escape($row['dinankavannuracisi']); ?></small></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-sm btn-secondary" disabled title="Manual approval disabled — automated WatchPay gateway verification only">
                                                <i class="bi bi-lock me-1"></i>Approve (Locked)
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary" disabled title="Manual rejection disabled — automated WatchPay gateway verification only">
                                                <i class="bi bi-lock me-1"></i>Reject (Locked)
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php 
                            }
                        } catch (\Exception $e) {
                            error_log("Error fetching pending deposits: " . $e->getMessage());
                            echo "<tr><td colspan='8' class='text-center text-danger'>Error loading pending deposits.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Completed Deposits Section -->
    <div class="col-12">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4">Completed Payment Records</h5>
            
            <div class="table-responsive">
                <table id="dep_comp" class="table custom-table text-light align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User ID</th>
                            <th>Mobile</th>
                            <th>Reference Number</th>
                            <th>Amount (₹)</th>
                            <th>Order ID</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Loaded dynamically via Server-Side Datatables -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Initialize DataTables
        $('#pendingDepositsTable').DataTable({
            "searching": true,
            "ordering": true,
            "pageLength": 20
        });

        $('#dep_comp').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": "deposit_update_approve.php",
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "pageLength": 20,
            "language": {
                "processing": '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>'
            }
        });
    });

    function approveDeposit(sid, uid, amount, date, refNum) {
        Swal.fire({
            title: 'Approve Payment?',
            html: `Are you sure you want to approve deposit of <strong>₹${amount}</strong> for User ID <strong>${uid}</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#6366f1',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Approve!'
        }).then((result) => {
            if (result.isConfirmed) {
                processDepositAction({
                    uid: uid,
                    amount: amount,
                    date: date,
                    sid: sid,
                    ref_num: refNum,
                    app: 'Approve Payment',
                    csrf_token: '<?php echo generate_csrf_token(); ?>'
                });
            }
        });
    }

    function rejectDeposit(sid, uid, amount, refNum) {
        Swal.fire({
            title: 'Reject Payment?',
            html: `Are you sure you want to reject deposit of <strong>₹${amount}</strong> for User ID <strong>${uid}</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Reject!'
        }).then((result) => {
            if (result.isConfirmed) {
                processDepositAction({
                    uid: uid,
                    amount: amount,
                    sid: sid,
                    ref_num: refNum,
                    rej: 'Reject Payment',
                    csrf_token: '<?php echo generate_csrf_token(); ?>'
                });
            }
        });
    }

    function processDepositAction(postData) {
        $.ajax({
            type: "POST",
            url: "admin_deposit_req.php",
            data: postData,
            success: function (response) {
                var arr = response.split('~');
                if (arr[0] == 1) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Deposit transaction has been processed.',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        // Hide row in pending table
                        $('.row-deposit-' + arr[1]).fadeOut('slow', function() {
                            $(this).remove();
                        });
                        // Reload completed table
                        $('#dep_comp').DataTable().ajax.reload();
                    });
                } else {
                    Swal.fire('Failed', 'Database update failed or validation error.', 'error');
                }
            },
            error: function () {
                Swal.fire('Error', 'Network or server error encountered.', 'error');
            }
        });
    }

    function copyUtr(utr) {
        if (!utr) return;
        navigator.clipboard.writeText(utr).then(() => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'UTR copied: ' + utr,
                showConfirmButton: false,
                timer: 1500,
                background: '#111827',
                color: '#f9fafb'
            });
        });
    }

    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>
