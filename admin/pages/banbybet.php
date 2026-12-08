<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}
?>
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4">Bet Banning Monitor (Hedging Scanner)</h5>
            
            <div class="table-responsive">
                <table id="betBanningTable" class="table custom-table text-light align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Username</th>
                            <th>Status</th>
                            <th>Warning / Illegal Activity</th>
                            <th>Action Controls</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($user = $all_users_stmt->fetch()): ?>
                            <tr>
                                <td><?php echo intval($user['id']); ?></td>
                                <td><strong><?php echo xss_escape($user['mobile']); ?></strong></td>
                                <td>
                                    <span class="badge <?php echo ($user['status'] == 1) ? 'bg-success' : 'bg-danger'; ?> py-2 px-3">
                                        <?php echo ($user['status'] == 1) ? 'Active' : 'Banned'; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (isset($warnings[$user['id']])): ?>
                                        <span class="badge bg-warning text-dark py-2 px-3"><?php echo xss_escape($warnings[$user['id']]); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small">No illegal bet detected</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm <?php echo ($user['status'] == 1) ? 'btn-danger' : 'btn-indigo'; ?>" onclick="toggleBan(<?php echo $user['id']; ?>, <?php echo $user['status']; ?>, '<?php echo xss_escape($user['mobile']); ?>')">
                                        <?php echo ($user['status'] == 1) ? 'Ban' : 'Unban'; ?>
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<form id="banToggleForm" method="POST" action="" class="d-none">
    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
    <input type="hidden" name="userid" id="banUserId">
    <input type="hidden" name="status" id="banUserStatus">
    <input type="hidden" name="toggleBan" value="1">
</form>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        $('#betBanningTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "pageLength": 25
        });
    });

    function toggleBan(id, status, mobile) {
        var action = status == 1 ? 'Ban' : 'Activate';
        var btnColor = status == 1 ? '#ef4444' : '#6366f1';
        
        Swal.fire({
            title: action + ' Player Account?',
            text: `Are you sure you want to ${action.toLowerCase()} user ${mobile}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: btnColor,
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, ' + action
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('banUserId').value = id;
                document.getElementById('banUserStatus').value = status;
                document.getElementById('banToggleForm').submit();
            }
        });
    }
</script>
