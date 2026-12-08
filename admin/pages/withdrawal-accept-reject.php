<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}
?>
<div class="row g-4 mb-4">
    <!-- Payout Details Card -->
    <div class="col-lg-6 mx-auto">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4 text-center text-indigo">Withdrawal Payout Details</h5>
            
            <div class="table-responsive">
                <table class="table table-borderless text-light align-middle">
                    <tbody>
                        <tr class="border-bottom border-secondary border-opacity-10">
                            <td class="text-muted fw-semibold">User Mobile:</td>
                            <td class="text-end fw-bold"><?php echo xss_escape($Result['mobile'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr class="border-bottom border-secondary border-opacity-10">
                            <td class="text-muted fw-semibold">Order ID:</td>
                            <td class="text-end"><code class="text-indigo"><?php echo xss_escape($Result['dharavahi'] ?? 'N/A'); ?></code></td>
                        </tr>
                        <tr class="border-bottom border-secondary border-opacity-10">
                            <td class="text-muted fw-semibold">Request Date:</td>
                            <td class="text-end text-muted"><?php echo date('d-m-Y H:i:s', strtotime($Result['dinankavannuracisi'])); ?></td>
                        </tr>
                        <tr class="border-bottom border-secondary border-opacity-10">
                            <td class="text-muted fw-semibold">Amount Request:</td>
                            <td class="text-end text-warning fw-bold fs-5">₹<?php echo money_format_safe($Result['motta']); ?></td>
                        </tr>
                        <tr class="border-bottom border-secondary border-opacity-10">
                            <td class="text-muted fw-semibold">Beneficiary Name:</td>
                            <td class="text-end fw-bold"><?php echo xss_escape($Result['beneficiaryName'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr class="border-bottom border-secondary border-opacity-10">
                            <td class="text-muted fw-semibold">Account Number:</td>
                            <td class="text-end fw-bold text-indigo"><?php echo xss_escape($Result['accountNumber'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr class="border-bottom border-secondary border-opacity-10">
                            <td class="text-muted fw-semibold">IFSC Code:</td>
                            <td class="text-end fw-bold"><?php echo xss_escape($Result['ifscCode'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">Gateway / Payout Type:</td>
                            <td class="text-end">
                                <span class="badge bg-indigo py-2 px-3">
                                    <?php
                                    switch ($Result['payoutType'] ?? 0) {
                                        case 23:
                                        case 1:
                                            echo 'BANK CARD';
                                            break;
                                        case 24:
                                            echo 'JAZZCASH';
                                            break;
                                        case 3:
                                            echo 'USDT';
                                            break;
                                        default:
                                            echo 'OTHER';
                                    }
                                    ?>
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <?php if ($Result['sthiti'] == 0): ?>
                <div class="d-flex flex-column gap-2 mt-4">
                    <button class="btn btn-indigo py-2.5" onclick="acceptRejectConfirm(<?php echo $Result['shonu']; ?>, 'accept')">
                        <i class="mdi mdi-check-circle me-1"></i> Approve & Payout Manually
                    </button>
                    <button class="btn btn-success py-2.5" onclick="gatewayPayment(<?php echo $Result['shonu']; ?>)">
                        <i class="mdi mdi-bank me-1"></i> Send via Auto Gateway (AIFFPay)
                    </button>
                    <button class="btn btn-outline-danger py-2.5" onclick="acceptRejectConfirm(<?php echo $Result['shonu']; ?>, 'reject')">
                        <i class="mdi mdi-close-circle me-1"></i> Reject Request (Refund Wallet)
                    </button>
                </div>
            <?php else: ?>
                <div class="alert alert-secondary text-center mt-4 border-0" style="background-color: rgba(255, 255, 255, 0.05); color: #9ca3af;">
                    This withdrawal request has already been processed (Status: <?php echo ($Result['sthiti'] == 1) ? 'Approved' : 'Rejected'; ?>).
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal: Adjust Balance / Confirm Action -->
<div id="confirmModal" class="modal fade" role="dialog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content bg-dark border border-secondary border-opacity-15 text-light" style="border-radius: 12px; backdrop-filter: blur(16px);">
            <div class="modal-header border-bottom border-secondary border-opacity-10">
                <h5 class="modal-title font-outfit" id="confirmTitle">Confirm Action</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <p id="confirmBody">Are you sure you want to proceed?</p>
                <div class="mb-3">
                    <label for="remark" class="form-label text-muted small fw-semibold">TRANSACTION REMARK / MEMO</label>
                    <input class="form-control form-glass" id="remark" name="remark" type="text" placeholder="Optional remark description">
                </div>
            </div>
            <input type="hidden" id="actionId">
            <input type="hidden" id="actionType">
            <div class="modal-footer border-top border-secondary border-opacity-10">
                <button type="button" class="btn btn-secondary py-2" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-indigo py-2 px-4" onclick="executeAcceptReject()">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Gateway Password verification -->
<div id="gatewayModal" class="modal fade" role="dialog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content bg-dark border border-secondary border-opacity-15 text-light" style="border-radius: 12px; backdrop-filter: blur(16px);">
            <div class="modal-header border-bottom border-secondary border-opacity-10">
                <h5 class="modal-title font-outfit">Gateway Authorization</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3 text-center">
                <p>Authorize payment for administrator:<br><strong id="authUsername" class="text-indigo"></strong></p>
                <div class="mb-3 text-start">
                    <label for="gatewayPassword" class="form-label text-muted small fw-semibold">CONFIRM ADMIN PASSWORD</label>
                    <input type="password" id="gatewayPassword" class="form-control form-glass" placeholder="Enter password to authorize" required>
                    <div id="passwordError" class="text-danger mt-1 small" style="display:none;">Incorrect password</div>
                </div>
            </div>
            <input type="hidden" id="gatewayId">
            <div class="modal-footer border-top border-secondary border-opacity-10">
                <button type="button" class="btn btn-secondary py-2" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-indigo py-2 px-4" onclick="processGatewayPayment()">Authorize Payout</button>
            </div>
        </div>
    </div>
</div>

<script>
    function acceptRejectConfirm(id, type) {
        $('#actionId').val(id);
        $('#actionType').val(type);
        
        var displayType = type === 'accept' ? 'Approve & Pay Manually' : 'Reject & Refund to Wallet';
        $('#confirmTitle').text(displayType);
        $('#confirmBody').html(`Are you sure you want to <strong>${type}</strong> this withdrawal request?`);
        $('#confirmModal').modal('show');
    }

    function executeAcceptReject() {
        var id = $('#actionId').val();
        var type = $('#actionType').val();
        var remark = $('#remark').val();

        $('#confirmModal').modal('hide');

        $.ajax({
            type: "POST",
            url: "manage_withdrawAction.php",
            data: { id: id, type: type, remark: remark },
            success: function (response) {
                if (response == 1) {
                    Swal.fire('Approved!', 'The withdrawal request was approved successfully.', 'success').then(() => {
                        window.location = 'withdraw_accept_list.php';
                    });
                } else if (response == 2) {
                    Swal.fire('Rejected!', 'The withdrawal request was rejected and funds were refunded to user wallet.', 'success').then(() => {
                        window.location = 'withdraw_reject_list.php';
                    });
                } else {
                    Swal.fire('Failed', 'Database processing error occurred.', 'error');
                }
            },
            error: function () {
                Swal.fire('Error', 'Network or server error encountered.', 'error');
            }
        });
    }

    function gatewayPayment(id) {
        // Fetch current active admin user from localStorage
        let user = JSON.parse(localStorage.getItem('user'));
        if (!user || !user.nirvahaka_hesaru) {
            Swal.fire('Session Expired', 'Please log in again to authenticate.', 'warning').then(() => {
                window.location.href = 'index.php';
            });
            return;
        }

        $('#authUsername').text(user.nirvahaka_hesaru);
        $('#gatewayId').val(id);
        $('#passwordError').hide();
        $('#gatewayPassword').val('');
        $('#gatewayModal').modal('show');
    }

    function processGatewayPayment() {
        let user = JSON.parse(localStorage.getItem('user'));
        if (!user || !user.nirvahaka_hesaru) {
            Swal.fire('Session Expired', 'Please log in again to authenticate.', 'warning').then(() => {
                window.location.href = 'index.php';
            });
            return;
        }
        
        var password = $('#gatewayPassword').val();
        var id = $('#gatewayId').val();
        
        if (!password) {
            $('#passwordError').text("Password is required").show();
            return;
        }
        
        $('#gatewayModal').modal('hide');
        
        // Show loading indicator using SweetAlert2
        Swal.fire({
            title: 'Connecting to Bank API...',
            text: 'Please wait while we authorize transfer through AIFFPay gateway.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        $.ajax({
            type: "POST",
            url: "gateway_withdrawal.php",
            data: {
                id: id,
                username: user.nirvahaka_hesaru,
                password: password,
                mobile: "<?php echo $Result['mobile']; ?>",
                amount: "<?php echo $Result['motta']; ?>",
                beneficiary: "<?php echo $Result['beneficiaryName'] ?? ''; ?>",
                account: "<?php echo $Result['accountNumber']; ?>",
                ifsc: "<?php echo $Result['ifscCode']; ?>",
                type: "<?php echo $Result['payoutType'] ?? 0; ?>"
            },
            success: function(response) {
                Swal.close();
                try {
                    // Try parsing if string
                    if (typeof response === 'string') {
                        response = JSON.parse(response.replace(/^.*?(\{.*\}).*?$/s, '$1'));
                    }

                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Payout Initiated!',
                            html: `<p>Auto gateway payment processed successfully.</p>
                                   <p><strong>Order Ref:</strong> ${response.reference || 'N/A'}</p>`,
                            confirmButtonText: 'OK',
                            allowOutsideClick: false
                        }).then(() => {
                            window.location = 'manage_gateway_withdraw.php';
                        });
                    } else {
                        let errorMsg = response.message || "Unknown gateway error occurred.";
                        if (response.gateway_code === 'auth_failed') {
                            Swal.fire('Authentication Failed', 'Admin password confirmation was incorrect.', 'error').then(() => {
                                $('#gatewayModal').modal('show');
                            });
                        } else {
                            Swal.fire('Gateway Payment Failed', errorMsg, 'error');
                        }
                    }
                } catch(e) {
                    console.error("JSON Error parsing response:", e, response);
                    Swal.fire('System Error', 'Invalid response from payment gateway parser.', 'error');
                }
            },
            error: function(xhr, status, error) {
                Swal.close();
                Swal.fire('Network Error', 'Could not establish connection to the payout gateway API.', 'error');
                console.error(xhr.responseText);
            }
        });
    }
</script>
