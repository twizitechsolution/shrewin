<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}
?>
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4">Pending Withdrawal Approvals</h5>
            
            <div class="table-responsive">
                <table id="withdrawalTable" class="table custom-table text-light align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>Sr.No</th>
                            <th>User Mobile</th>
                            <th>Amount (₹)</th>
                            <th>Payout Type</th>
                            <th>Order ID</th>
                            <th>Req. Date</th>
                            <th>Action Controls</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            $stmt = $pdo->query("
                                SELECT w.*, 
                                       (SELECT mobile FROM shonu_subjects WHERE id = w.balakedara) AS user_mobile
                                FROM hintegedukolli w
                                WHERE w.sthiti = '0' 
                                  AND (w.gateway_status IS NULL OR w.gateway_status != 1)
                                ORDER BY w.shonu DESC
                            ");
                            $i = 0;
                            while ($row = $stmt->fetch()) {
                                $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td>
                                        <a href="user-details.php?user=<?php echo $row['balakedara']; ?>" class="fw-bold text-light text-decoration-none" title="Inspect Player">
                                            <?php echo xss_escape($row['user_mobile'] ?? 'N/A'); ?> <i class="bi bi-box-arrow-up-right ms-1 text-muted" style="font-size: 10px;"></i>
                                        </a>
                                    </td>
                                    <td class="text-warning fw-bold">₹<?php echo money_format_safe($row['motta']); ?></td>
                                    <td><span class="badge bg-secondary">Bank Card</span></td>
                                    <td><code class="text-indigo"><?php echo xss_escape($row['dharavahi']); ?></code></td>
                                    <td><small class="text-muted"><?php echo date('d-m-Y H:i:s', strtotime($row['dinankavannuracisi'])); ?></small></td>
                                    <td>
                                        <a href="withdrawal-accept-reject.php?id=<?php echo $row['shonu']; ?>" class="btn btn-sm btn-indigo">
                                            <i class="mdi mdi-eye me-1"></i> Review Request
                                        </a>
                                    </td>
                                </tr>
                                <?php 
                            }
                        } catch (\Exception $e) {
                            error_log("Error loading pending withdrawals: " . $e->getMessage());
                            echo "<tr><td colspan='7' class='text-center text-danger'>Error loading withdrawal requests.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        $('#withdrawalTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "pageLength": 20,
            "language": {
                "search": "Global Search:"
            }
        });
    });
</script>
