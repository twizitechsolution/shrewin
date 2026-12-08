<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}
?>
<div class="row">
    <div class="col-12">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="font-outfit m-0">User Accounts List</h5>
                <?php if (isset($_GET['msg']) && $_GET['msg'] == "updt"): ?>
                    <span class="badge bg-success py-2 px-3">Wallet Updated Successfully</span>
                <?php endif; ?>
            </div>
            
            <div class="table-responsive">
                <table id="userTable" class="table custom-table text-light align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>Mobile</th>
                            <th>Own Code</th>
                            <th>IP Address</th>
                            <th>Cust ID</th>
                            <th>Wallet Balance</th>         
                            <th>Total Recharges</th>
                            <th>1st Recharge</th>
                            <th>Registration Date</th>
                            <th>Action Controls</th>
                            <th>Password (Masked)</th>
                            <th>IFSC</th>
                            <th>Account No.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Populated dynamically via server-side DataTable AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Adjust Balance -->
<div id="balanceModal" class="modal fade" role="dialog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content bg-dark border border-secondary border-opacity-15 text-light" style="border-radius: 12px; backdrop-filter: blur(16px);">
            <div class="modal-header border-bottom border-secondary border-opacity-10">
                <h5 class="modal-title font-outfit" id="modalTitle">Adjust Wallet Balance</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="balanceForm" autocomplete="off">
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label for="amount" class="form-label text-muted small fw-semibold">NEW BALANCE AMOUNT</label>
                        <input class="form-control form-glass" id="amount" name="amount" type="number" step="0.01" required>
                        <input id="editid" name="editid" type="hidden">
                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary border-opacity-10">
                    <button type="button" class="btn btn-secondary py-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-indigo py-2 px-4">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Initialize DataTables
        const table = $('#userTable').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": "manage_user_data.php",
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": false,
            "info": true,
            "pageLength": 20,
            "dom": 'lrtip',
            "language": {
                "processing": '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>'
            }
        });

        // Search Filters logic
        $('#userTable thead th').each(function (index) {
            const title = $(this).text();
            if (title === 'Mobile' || title === 'Cust ID' || title === 'IP Address') {
                $(this).html(title + '<br><input type="text" class="form-control form-glass py-1 px-2 mt-1 fs-7" style="max-width: 120px;" placeholder="Search..." />');
            }
        });

        // Apply Column Search
        table.columns().every(function () {
            const column = this;
            $('input', this.header()).on('keyup change', function () {
                if (column.search() !== this.value) {
                    column.search(this.value).draw();
                }
            });
        });
        
        // Handle Balance adjustment form submission
        $("#balanceForm").on('submit', function(e) {
            e.preventDefault();
            
            $.ajax({
                type: "POST", 
                url: "updatewalletNow.php",              
                data: new FormData(this), 
                contentType: false,       
                cache: false,             
                processData: false,       
                success: function(html) {
                    if (html == 1) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated!',
                            text: 'Balance adjusted successfully.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            $('#balanceModal').modal('hide');
                            table.ajax.reload();
                        });
                    } else { 
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed',
                            text: 'Database update failed or session invalid.'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Network error processing balance change.'
                    });
                }
            });
        });
    });

    // Helper functions called from table action buttons
    function edit(id, mob, balance) {
        $('#balanceModal').modal('show');
        document.getElementById('modalTitle').innerHTML = 'Adjust Wallet Balance<br><small class="text-muted">User ID: ' + mob + '</small>';
        document.getElementById('amount').value = balance;
        document.getElementById('editid').value = id;
    }

    function delete_row(Id) {
        Swal.fire({
            title: 'Delete User Account?',
            text: "Are you sure you want to permanently delete this user?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Delete!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "Post",
                    data: {
                        id: Id,
                        type: "delete",
                        csrf_token: "<?php echo generate_csrf_token(); ?>"
                    },
                    url: "manage_userAction.php",
                    success: function (html) { 
                        if (html == 1) {
                            Swal.fire('Deleted!', 'User has been deleted.', 'success').then(() => {
                                $('#userTable').DataTable().ajax.reload();
                            });
                        } else {
                            Swal.fire('Failed', 'Some technical problem occurred.', 'error');
                        }
                    }
                });
            }
        });
    }

    function Respond(Id) {
        Swal.fire({
            title: 'Ban Player Account?',
            text: "Are you sure you want to ban/disable this user account?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f59e0b',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Ban Account'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "Post",
                    data: {
                        id: Id,
                        type: "chk",
                        csrf_token: "<?php echo generate_csrf_token(); ?>"
                    },
                    url: "manage_userAction.php",
                    success: function () {
                        Swal.fire('Banned!', 'Player has been banned.', 'success').then(() => {
                            $('#userTable').DataTable().ajax.reload();
                        });
                    }
                });
            }
        });
    }

    function UnRespond(Id) {
        Swal.fire({
            title: 'Activate User Account?',
            text: "Are you sure you want to unban/publish this account?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Activate'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "Post",
                    data: {
                        id: Id,
                        type: "unchk",
                        csrf_token: "<?php echo generate_csrf_token(); ?>"
                    },
                    url: "manage_userAction.php",
                    success: function () {
                        Swal.fire('Activated!', 'Player account is now active.', 'success').then(() => {
                            $('#userTable').DataTable().ajax.reload();
                        });
                    }
                });
            }
        });
    }
</script>
