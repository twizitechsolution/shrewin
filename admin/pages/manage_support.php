<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}
?>
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4"><?php echo xss_escape($interval_title); ?></h5>
            
            <div class="table-responsive">
                <table id="supportTicketsTable" class="table custom-table text-light align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>Ticket ID</th>
                            <th>User ID</th>
                            <th>Order No / Ref</th>
                            <?php if ($prob_type === 'IFSC Modification'): ?>
                                <th>IFSC Code</th>
                                <th>Bank Account No</th>
                            <?php else: ?>
                                <th>Amount (₹)</th>
                                <th>User Description</th>
                            <?php endif; ?>
                            <th>Uploaded Media</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            $stmt = $pdo->prepare("SELECT * FROM your_table WHERE prob = ? AND status = 2 ORDER BY id DESC");
                            $stmt->execute([$prob_type]);
                            
                            while ($row = $stmt->fetch()) {
                                ?>
                                <tr class="row-ticket-<?php echo $row['id']; ?>">
                                    <td><?php echo intval($row['id']); ?></td>
                                    <td><strong><?php echo intval($row['userid']); ?></strong></td>
                                    <td><code class="text-indigo"><?php echo xss_escape($row['deposit_order_no'] ?? 'N/A'); ?></code></td>
                                    
                                    <?php if ($prob_type === 'IFSC Modification'): ?>
                                        <td><code><?php echo xss_escape($row['ifsc'] ?? 'N/A'); ?></code></td>
                                        <td><?php echo xss_escape($row['bank_account_number'] ?? 'N/A'); ?></td>
                                    <?php else: ?>
                                        <td class="text-warning fw-bold">₹<?php echo money_format_safe($row['order_amount'] ?? 0); ?></td>
                                        <td>
                                            <small class="text-muted">
                                                <?php echo xss_escape($row['text_content'] ?? ($row['utr'] ? 'UTR: ' . $row['utr'] : 'N/A')); ?>
                                            </small>
                                        </td>
                                    <?php endif; ?>
                                    
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            <?php if (!empty($row['file_upload'])): ?>
                                                <a href="/service/api/Common/uploads/<?php echo xss_escape($row['file_upload']); ?>" target="_blank" class="btn btn-sm btn-link text-indigo text-start p-0">
                                                    <i class="mdi mdi-attachment me-1"></i>Attachment 1
                                                </a>
                                            <?php endif; ?>
                                            <?php if (!empty($row['image_upload'])): ?>
                                                <a href="/service/api/Common/uploads/<?php echo xss_escape($row['image_upload']); ?>" target="_blank" class="btn btn-sm btn-link text-indigo text-start p-0">
                                                    <i class="mdi mdi-image me-1"></i>Attachment 2
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-indigo" onclick="respondTicket(<?php echo $row['id']; ?>, '<?php echo xss_escape($row['remarks'] ?? ''); ?>')">
                                            Do Response
                                        </button>
                                    </td>
                                </tr>
                                <?php
                            }
                        } catch (\Exception $e) {
                            error_log("Error loading support tickets: " . $e->getMessage());
                            echo "<tr><td colspan='6' class='text-center text-danger'>Error loading support tickets.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Edit Remarks / Response -->
<div id="responseModal" class="modal fade" role="dialog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content bg-dark border border-secondary border-opacity-15 text-light" style="border-radius: 12px; backdrop-filter: blur(16px);">
            <div class="modal-header border-bottom border-secondary border-opacity-10">
                <h5 class="modal-title font-outfit text-indigo">Send Response</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="responseForm" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <input type="hidden" id="ticketId" name="id">
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label for="editRemarks" class="form-label text-muted small fw-semibold">REMARKS / MESSAGE</label>
                        <textarea class="form-control form-glass text-light" id="editRemarks" name="remarks" rows="4" placeholder="Enter message to player" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary border-opacity-10">
                    <button type="button" class="btn btn-secondary py-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-indigo py-2 px-4">Send Message</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        $('#supportTicketsTable').DataTable({
            "pageLength": 20
        });

        // Submit form response
        $("#responseForm").on('submit', function (e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Confirm Response?',
                text: "Are you sure you want to send this message to the user?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#6366f1',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Send'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "update_remarks.php",
                        data: $("#responseForm").serialize(),
                        success: function (response) {
                            if (response.status === "success") {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sent!',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    $('#responseModal').modal('hide');
                                    var id = $('#ticketId').val();
                                    $('.row-ticket-' + id).fadeOut('slow', function() {
                                        $(this).remove();
                                    });
                                });
                            } else {
                                Swal.fire('Failed', response.message, 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'Network or request error.', 'error');
                        }
                    });
                }
            });
        });
    });

    function respondTicket(id, remarks) {
        $('#ticketId').val(id);
        $('#editRemarks').val(remarks);
        $('#responseModal').modal('show');
    }
</script>
