<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}
?>
<div class="row g-4 mb-4">
    <div class="col-lg-6 mx-auto">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4 text-center text-indigo">Assign Bonus to User Wallet</h5>
            
            <form id="bonusForm" method="POST" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                
                <div class="mb-3">
                    <label for="user_id" class="form-label text-muted small fw-semibold">USER ID</label>
                    <input type="number" class="form-control form-glass" name="user_id" id="user_id" placeholder="Enter recipient player User ID" required>
                </div>
                
                <div class="mb-3">
                    <label for="type" class="form-label text-muted small fw-semibold">BONUS CATEGORY</label>
                    <select class="form-select form-glass text-light" name="type" id="type" required>
                        <?php foreach ($bonusTypes as $typeId => $typeName): ?>
                            <option value="<?php echo $typeId; ?>"><?php echo xss_escape($typeName); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="amount" class="form-label text-muted small fw-semibold">BONUS AMOUNT (₹)</label>
                    <input type="number" step="0.01" min="0.01" class="form-control form-glass" name="amount" id="amount" placeholder="e.g. 500.00" required>
                </div>
                
                <div class="mb-3">
                    <label for="remark" class="form-label text-muted small fw-semibold">REMARK / AUDIT NOTE</label>
                    <textarea class="form-control form-glass" name="remark" id="remark" rows="3" placeholder="Describe reason for this manual credit award (optional)"></textarea>
                </div>
                
                <div class="d-flex mt-4">
                    <button type="submit" class="btn btn-indigo flex-grow-1 py-2.5">Credit Bonus Wallet</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.getElementById("bonusForm").addEventListener("submit", function(e) {
            e.preventDefault();
            
            var uid = document.getElementById("user_id").value;
            var amt = document.getElementById("amount").value;
            var typeText = document.getElementById("type").options[document.getElementById("type").selectedIndex].text;

            Swal.fire({
                title: 'Confirm Bonus Credit?',
                html: `Are you sure you want to award <strong>₹${amt}</strong> as <strong>${typeText}</strong> to User ID <strong>${uid}</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6366f1',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Award Bonus'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit form via normal POST to trigger success alert
                    e.target.submit();
                }
            });
        });
    });
</script>
