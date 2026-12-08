<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}
?>
<div class="row g-4 mb-4">
    <!-- Transaction form -->
    <div class="col-lg-5">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4">Manage Extra Funds</h5>
            <form action="#" id="fundsForm" method="POST" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                
                <div class="mb-3">
                    <label for="userid" class="form-label text-muted small fw-semibold">USER ID</label>
                    <input type="number" name="userid" id="userid" class="form-control form-glass" required placeholder="Enter User ID">
                </div>
                
                <div class="mb-3">
                    <label for="amount" class="form-label text-muted small fw-semibold">AMOUNT (₹)</label>
                    <input type="number" step="0.01" name="amount" id="amount" class="form-control form-glass" required placeholder="Enter Amount">
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-muted small fw-semibold d-block">TRANSACTION TYPE</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="transaction_type" value="credit" id="creditType" checked>
                        <label class="form-check-label text-light" for="creditType">Increase Balance</label>
                    </div>
                    <div class="form-check form-check-inline ms-3">
                        <input class="form-check-input" type="radio" name="transaction_type" value="debit" id="debitType">
                        <label class="form-check-label text-light" for="debitType">Decrease Balance</label>
                    </div>
                </div>
                
                <div class="d-flex mt-4">
                    <button type="submit" name="submit" class="btn btn-indigo flex-grow-1 py-2.5">Process Transaction</button>
                </div>
            </form>
        </div>
    </div>

    <!-- History list -->
    <div class="col-lg-7">
        <div class="glass-card p-4 h-100">
            <h5 class="font-outfit mb-4">Extra Funds Transaction History</h5>
            
            <div class="table-responsive">
                <table id="transactionTable" class="table custom-table text-light align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User ID</th>
                            <th>Amount (₹)</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $transactions->fetch()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><strong><?php echo intval($row['userid']); ?></strong></td>
                                <td class="text-warning fw-bold">₹<?php echo money_format_safe($row['amount']); ?></td>
                                <td>
                                    <span class="badge <?php echo $row['transaction_type'] == 'credit' ? 'bg-success' : 'bg-danger'; ?> py-1.5 px-2.5">
                                        <?php echo $row['transaction_type'] == 'credit' ? 'Increase' : 'Decrease'; ?>
                                    </span>
                                </td>
                                <td><small class="text-muted"><?php echo xss_escape($row['created_at']); ?></small></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteTransaction(<?php echo $row['id']; ?>)">Delete</button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<form id="deleteTransactionForm" method="POST" action="" class="d-none">
    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
    <input type="hidden" name="transaction_id" id="deleteTxId">
    <input type="hidden" name="delete_transaction" value="1">
</form>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        $('#transactionTable').DataTable({
            "order": [[0, 'desc']],
            "pageLength": 10
        });

        document.getElementById('fundsForm').addEventListener('submit', function(e) {
            e.preventDefault();
            var uid = document.getElementById('userid').value;
            var amt = document.getElementById('amount').value;
            var type = document.querySelector('input[name="transaction_type"]:checked').value;
            var typeText = type === 'credit' ? 'Increase Balance' : 'Decrease Balance';

            Swal.fire({
                title: 'Confirm Transaction?',
                html: `Are you sure you want to <strong>${typeText}</strong> by <strong>₹${amt}</strong> for User ID <strong>${uid}</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6366f1',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Process!'
            }).then((result) => {
                if (result.isConfirmed) {
                    e.target.submit();
                }
            });
        });
    });

    function deleteTransaction(id) {
        Swal.fire({
            title: 'Delete Transaction?',
            text: "Are you sure you want to permanently delete this transaction record?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Delete!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteTxId').value = id;
                document.getElementById('deleteTransactionForm').submit();
            }
        });
    }

    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>
