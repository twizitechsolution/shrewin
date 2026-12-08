<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}

$status_filter = $status_filter ?? '1';
$status_title = ($status_filter === '1') ? 'Accepted Withdrawals' : 'Rejected Withdrawals';

try {
    $stmt = $pdo->prepare("SELECT w.*, u.mobile, u.id as user_id 
                           FROM hintegedukolli w 
                           LEFT JOIN shonu_subjects u ON w.balakedara = u.id 
                           WHERE w.sthiti = ? 
                           ORDER BY w.shonu DESC");
    $stmt->execute([$status_filter]);
    $withdrawals = $stmt->fetchAll();
} catch (\Exception $e) {
    $withdrawals = [];
    $error_msg = "Error loading withdrawals: " . $e->getMessage();
}
?>

<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4 text-indigo"><?php echo xss_escape($status_title); ?></h5>
            
            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger" role="alert">
                    <i class="mdi mdi-alert-circle me-2"></i><?php echo xss_escape($error_msg); ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table id="withdrawalsTable" class="table custom-table text-light align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>Sr.No</th>
                            <th>User ID</th>
                            <th>User Mobile</th>
                            <th>Amount (₹)</th>
                            <th>Order ID</th>
                            <th>Payout Type</th>
                            <th>Req. Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $i = 0;
                        $total_amount = 0;
                        foreach ($withdrawals as $row) {
                            $i++;
                            $total_amount += $row['motta'];
                            ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><strong><?php echo intval($row['user_id'] ?? $row['balakedara']); ?></strong></td>
                                <td><?php echo xss_escape($row['mobile'] ?? 'N/A'); ?></td>
                                <td class="<?php echo ($status_filter === '1') ? 'text-success' : 'text-danger'; ?> fw-bold">
                                    ₹<?php echo money_format_safe($row['motta']); ?>
                                </td>
                                <td><code class="text-indigo"><?php echo xss_escape($row['dharavahi'] ?? 'N/A'); ?></code></td>
                                <td>
                                    <span class="badge bg-indigo bg-opacity-10 text-indigo border border-indigo border-opacity-10 py-1 px-2.5">
                                        Bank
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?php echo date('d-m-Y H:i', strtotime($row['dinankavannuracisi'])); ?>
                                    </small>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <?php if (count($withdrawals) > 0): ?>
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
        $('#withdrawalsTable').DataTable({
            "pageLength": 20,
            "ordering": false
        });
    });
</script>
