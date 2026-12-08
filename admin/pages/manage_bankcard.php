<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}

$success_msg = '';
$error_msg = '';
$user_records = [];
$userid = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search_user'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error_msg = 'CSRF token validation failed.';
    } else {
        $userid = trim($_POST['userid'] ?? '');
        if (!empty($userid)) {
            try {
                $stmt = $pdo->prepare("SELECT * FROM khate WHERE byabaharkarta = ? AND sthiti = 1");
                $stmt->execute([$userid]);
                $user_records = $stmt->fetchAll();
                if (count($user_records) == 0) {
                    $error_msg = "No bank details found for User ID $userid.";
                }
            } catch (\Exception $e) {
                $error_msg = "Error fetching user bank details: " . $e->getMessage();
            }
        } else {
            $error_msg = "Please enter a valid User ID.";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error_msg = 'CSRF token validation failed.';
    } else {
        $userid = trim($_POST['userid'] ?? '');
        $account = trim($_POST['account'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $type = trim($_POST['type'] ?? '');
        $old_kod = trim($_POST['old_kod'] ?? '');

        if (!empty($userid) && !empty($account) && !empty($name) && !empty($type)) {
            try {
                $stmt = $pdo->prepare("UPDATE khate SET khatesankhye = ?, phalanubhavi = ?, kod = ? WHERE byabaharkarta = ? AND kod = ?");
                $stmt->execute([$account, $name, $type, $userid, $old_kod]);
                
                $success_msg = "Bank details updated successfully.";
                log_activity($pdo, $_SESSION['unohs'], 'update_bankcard', $userid, "Updated bankcard account: $account, name: $name, type: $type");
                
                // Re-fetch records
                $stmt = $pdo->prepare("SELECT * FROM khate WHERE byabaharkarta = ? AND sthiti = 1");
                $stmt->execute([$userid]);
                $user_records = $stmt->fetchAll();
            } catch (\Exception $e) {
                $error_msg = "Failed to update bank details: " . $e->getMessage();
            }
        } else {
            $error_msg = "All fields are required for update.";
        }
    }
}
?>

<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4 text-indigo">Modify Bank Details</h5>
            
            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger alert-dismissible fade show" role="alert">
                    <i class="mdi mdi-alert-circle me-2"></i><?php echo xss_escape($error_msg); ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success_msg)): ?>
                <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success alert-dismissible fade show" role="alert">
                    <i class="mdi mdi-check-circle me-2"></i><?php echo xss_escape($success_msg); ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Search Form -->
            <form action="" method="post" autocomplete="off" class="mb-4">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <div class="row align-items-end g-3">
                    <div class="col-md-6 col-lg-4">
                        <label for="userid" class="form-label text-muted small fw-semibold">ENTER USER ID</label>
                        <input type="number" name="userid" class="form-control form-glass text-light py-2.5" id="userid" required placeholder="e.g. 10042" value="<?php echo xss_escape($userid); ?>">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" name="search_user" class="btn btn-indigo w-100 py-2.5">
                            <i class="mdi mdi-magnify me-1"></i>Search Bank Card
                        </button>
                    </div>
                </div>
            </form>

            <!-- Bank Details Table -->
            <?php if (count($user_records) > 0): ?>
                <div class="border-top border-secondary border-opacity-15 pt-4">
                    <h6 class="font-outfit mb-3 text-indigo">Current Bank Details</h6>
                    <div class="table-responsive">
                        <table class="table custom-table text-light align-middle">
                            <thead>
                                <tr>
                                    <th>Account Type</th>
                                    <th>Account Number</th>
                                    <th>Account Holder</th>
                                    <th>IFSC / Code</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($user_records as $row): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-indigo bg-opacity-10 text-indigo border border-indigo border-opacity-10 py-1 px-2.5">
                                                <?php
                                                if ($row['kod'] == 6) echo 'BANK';
                                                elseif ($row['kod'] == 23) echo 'EASYPAISA';
                                                elseif ($row['kod'] == 24) echo 'JAZZCASH';
                                                else echo 'OTHER (Type: ' . xss_escape($row['kod']) . ')';
                                                ?>
                                            </span>
                                        </td>
                                        <td><code class="text-light fs-6"><?php echo xss_escape($row['khatesankhye']); ?></code></td>
                                        <td><strong><?php echo xss_escape($row['phalanubhavi']); ?></strong></td>
                                        <td><code><?php echo xss_escape($row['kod']); ?></code></td>
                                        <td>
                                            <button class="btn btn-sm btn-indigo px-3" onclick="showUpdateForm('<?php echo xss_escape($row['kod']); ?>', '<?php echo xss_escape($row['khatesankhye']); ?>', '<?php echo xss_escape($row['phalanubhavi']); ?>')">
                                                <i class="mdi mdi-pencil me-1"></i>Edit
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Update Form (hidden by default, shown via JS) -->
                <div class="glass-card border border-secondary border-opacity-15 mt-4 p-4 d-none" id="updateFormSection">
                    <h6 class="font-outfit mb-4 text-indigo"><i class="mdi mdi-pencil-circle me-1"></i>Update Bank Details</h6>
                    
                    <form action="" method="post" autocomplete="off">
                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                        <input type="hidden" name="userid" value="<?php echo xss_escape($userid); ?>">
                        <input type="hidden" name="old_kod" id="oldType">
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="updateAccount" class="form-label text-muted small fw-semibold">ACCOUNT NUMBER</label>
                                <input type="text" name="account" id="updateAccount" class="form-control form-glass text-light py-2.5" required>
                            </div>
                            <div class="col-md-6">
                                <label for="updateName" class="form-label text-muted small fw-semibold">ACCOUNT HOLDER NAME</label>
                                <input type="text" name="name" id="updateName" class="form-control form-glass text-light py-2.5" required>
                            </div>
                            <div class="col-md-6">
                                <label for="updateType" class="form-label text-muted small fw-semibold">ACCOUNT TYPE / IFSC CODE</label>
                                <input type="text" name="type" id="updateType" class="form-control form-glass text-light py-2.5" required>
                                <div class="form-text text-muted small">Standard codes: 6 = BANK, 23 = EASYPAISA, 24 = JAZZCASH, 25 = OTHER. Or enter standard bank IFSC code.</div>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" name="update" class="btn btn-indigo py-2 px-4">
                                <i class="mdi mdi-content-save me-1"></i>Save Changes
                            </button>
                            <button type="button" class="btn btn-secondary py-2 px-4" onclick="hideUpdateForm()">Cancel</button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function showUpdateForm(type, account, name) {
        const section = document.getElementById('updateFormSection');
        section.classList.remove('d-none');
        document.getElementById('updateType').value = type;
        document.getElementById('oldType').value = type;
        document.getElementById('updateAccount').value = account;
        document.getElementById('updateName').value = name;
        section.scrollIntoView({ behavior: 'smooth' });
    }
    
    function hideUpdateForm() {
        document.getElementById('updateFormSection').classList.add('d-none');
    }
</script>
