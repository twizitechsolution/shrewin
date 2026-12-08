<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}

$success_msg = '';
$error_msg = '';

if (isset($_POST['newupi']) && !empty($_POST['newupi'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error_msg = 'CSRF token validation failed.';
    } else {
        $usdt_addr = trim($_POST['newupi']);
        try {
            $stmt = $pdo->prepare("INSERT INTO deyyamrici (maulya, sthiti) VALUES (?, '0')");
            $stmt->execute([$usdt_addr]);
            $success_msg = 'USDT Address successfully added.';
            log_activity($pdo, $_SESSION['unohs'], 'add_usdt', null, "Added USDT Address: $usdt_addr");
        } catch (\Exception $e) {
            $error_msg = 'Failed to add USDT Address: ' . $e->getMessage();
        }
    }
}

if (isset($_POST['upiid']) && !empty($_POST['upiid'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error_msg = 'CSRF token validation failed.';
    } else {
        $active_usdt = $_POST['upiid'];
        try {
            $pdo->beginTransaction();
            $pdo->exec("UPDATE deyyamrici SET sthiti = '0'");
            $stmt = $pdo->prepare("UPDATE deyyamrici SET sthiti = '1' WHERE maulya = ?");
            $stmt->execute([$active_usdt]);
            $pdo->commit();
            $success_msg = 'Active USDT Address updated successfully.';
            log_activity($pdo, $_SESSION['unohs'], 'set_active_usdt', null, "Set active USDT: $active_usdt");
        } catch (\Exception $e) {
            $pdo->rollBack();
            $error_msg = 'Failed to update active USDT: ' . $e->getMessage();
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM deyyamrici ORDER BY shonu DESC");
    $usdt_list = $stmt->fetchAll();
} catch (\Exception $e) {
    $usdt_list = [];
    $error_msg = 'Failed to fetch USDT list: ' . $e->getMessage();
}
?>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4 text-indigo">Add New USDT Address</h5>
            
            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 bg-danger bg-opacity-10 text-danger" role="alert">
                    <i class="mdi mdi-alert-circle me-2"></i><?php echo xss_escape($error_msg); ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success_msg)): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 bg-success bg-opacity-10 text-success" role="alert">
                    <i class="mdi mdi-check-circle me-2"></i><?php echo xss_escape($success_msg); ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="" method="post" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <div class="mb-4">
                    <label for="newupi" class="form-label text-muted small fw-semibold">USDT Address (TRC20)</label>
                    <input type="text" class="form-control form-glass text-light py-2.5" id="newupi" name="newupi" placeholder="e.g. TR7NHqjeKQxGTCi8q8EF4SSNKZrm175Bvd" required>
                </div>
                <button type="submit" class="btn btn-indigo w-100 py-2.5">
                    <i class="mdi mdi-plus-circle me-1"></i>Add USDT Address
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4 text-indigo">Manage Active USDT Address</h5>
            
            <form action="" method="post" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                
                <div class="mb-4">
                    <label class="form-label text-muted small fw-semibold d-block mb-3">SELECT ACTIVE USDT ADDRESS</label>
                    <div class="d-flex flex-column gap-3">
                        <?php if (count($usdt_list) > 0): ?>
                            <?php foreach ($usdt_list as $row): ?>
                                <div class="form-check custom-radio">
                                    <input class="form-check-input" type="radio" name="upiid" id="usdt_<?php echo $row['shonu']; ?>" value="<?php echo xss_escape($row['maulya']); ?>" <?php echo ($row['sthiti'] == '1') ? 'checked' : ''; ?>>
                                    <label class="form-check-label text-light ms-2 d-flex align-items-center justify-content-between w-100" for="usdt_<?php echo $row['shonu']; ?>">
                                        <span class="text-truncate" style="max-width: 80%; font-family: monospace;"><?php echo xss_escape($row['maulya']); ?></span>
                                        <?php if ($row['sthiti'] == '1'): ?>
                                            <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-10 py-1 px-2 flex-shrink-0">Active</span>
                                        <?php endif; ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted small">No USDT addresses configured yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if (count($usdt_list) > 0): ?>
                    <button type="submit" class="btn btn-indigo w-100 py-2.5">
                        <i class="mdi mdi-content-save me-1"></i>Save Active USDT Address
                    </button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>
