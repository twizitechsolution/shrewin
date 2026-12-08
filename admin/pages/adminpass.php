<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}
?>
<div class="row g-4 mb-4">
    <div class="col-lg-6 mx-auto">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4 text-center text-indigo">Change Admin Password</h5>
            
            <form id="passForm" autocomplete="off">
                <div class="mb-4">
                    <label for="newpass" class="form-label text-muted small fw-semibold">NEW SECURE PASSWORD</label>
                    <input name="newpass" id="newpass" type="password" placeholder="Minimum 6 characters recommended" required class="form-control form-glass" />
                </div>
                
                <div class="d-flex">
                    <button type="submit" class="btn btn-indigo flex-grow-1 py-2.5">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.getElementById("passForm").addEventListener("submit", function(e) {
            e.preventDefault();
            let newpass = document.getElementById("newpass").value;
            
            Swal.fire({
                title: 'Confirm Password Change?',
                text: "Are you sure you want to update your administration password?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6366f1',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Update'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "adminpass.php",
                        data: {
                            newupi: newpass,
                            csrf_token: "<?php echo generate_csrf_token(); ?>"
                        },
                        success: function (response) {
                            try {
                                var data = JSON.parse(response);
                                if (data.status === "success") {
                                    Swal.fire('Updated!', data.message, 'success').then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire('Failed', data.message, 'error');
                                }
                            } catch(e) {
                                Swal.fire('Error', 'Invalid server response.', 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'Network error occurred.', 'error');
                        }
                    });
                }
            });
        });
    });
</script>
