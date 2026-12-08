<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}

try {
    $stmt = $pdo->query("SELECT w.*, u.mobile 
                         FROM hintegedukolli w 
                         LEFT JOIN shonu_subjects u ON w.balakedara = u.id 
                         WHERE w.gateway_status = 1 
                         ORDER BY w.shonu DESC");
    $gateway_withdrawals = $stmt->fetchAll();
} catch (\Exception $e) {
    $gateway_withdrawals = [];
    $error_msg = "Error loading gateway withdrawals: " . $e->getMessage();
}
?>

<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4 text-indigo">Gateway Withdrawal History</h5>
            
            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger" role="alert">
                    <i class="mdi mdi-alert-circle me-2"></i><?php echo xss_escape($error_msg); ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table id="gatewayWithdrawTable" class="table custom-table text-light align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>Sr.No</th>
                            <th>User Mobile</th>
                            <th>Amount (₹)</th>
                            <th>Gateway ID</th>
                            <th>Order ID</th>
                            <th>Req. Date</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $i = 0;
                        $total_amount = 0;
                        foreach ($gateway_withdrawals as $row) {
                            $i++;
                            $total_amount += $row['motta'];
                            ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><strong><?php echo xss_escape($row['mobile'] ?? 'N/A'); ?></strong></td>
                                <td class="text-warning fw-bold">₹<?php echo money_format_safe($row['motta']); ?></td>
                                <td><code class="text-indigo"><?php echo xss_escape($row['dharavahi'] ?? 'N/A'); ?></code></td>
                                <td><code><?php echo xss_escape($row['old_dharavahi'] ?? 'N/A'); ?></code></td>
                                <td>
                                    <small class="text-muted">
                                        <?php echo date('d-m-Y H:i', strtotime($row['dinankavannuracisi'])); ?>
                                    </small>
                                </td>
                                <td>
                                    <?php if ($row['sthiti'] == 0): ?>
                                        <span class="badge bg-warning bg-opacity-15 text-warning border border-warning border-opacity-10 py-1 px-2.5">Processing</span>
                                    <?php elseif ($row['sthiti'] == 1): ?>
                                        <span class="badge bg-success bg-opacity-15 text-success border border-success border-opacity-10 py-1 px-2.5">Completed</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-15 text-danger border border-danger border-opacity-10 py-1 px-2.5">Rejected</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small class="text-muted"><?php echo xss_escape($row['remarks'] ?? 'N/A'); ?></small>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <?php if (count($gateway_withdrawals) > 0): ?>
                <div class="mt-4 pt-3 border-top border-secondary border-opacity-15 d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Showing <?php echo $i; ?> records</span>
                    <div class="text-end">
                        <span class="text-muted small d-block mb-1">TOTAL AMOUNT</span>
                        <h4 class="font-outfit text-indigo mb-0 fw-bold">₹<?php echo money_format_safe($total_amount); ?></h4>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        $('#gatewayWithdrawTable').DataTable({
            "pageLength": 20,
            "ordering": false
        });
    });
</script>
