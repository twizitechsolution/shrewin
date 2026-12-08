<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}

$success_msg = '';
$error_msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["image"])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error_msg = 'CSRF token validation failed.';
    } else {
        $target_dir = __DIR__ . "/../../public_html/images_usdt/";
        if (!file_exists($target_dir)) {
            $target_dir = "../public_html/images_usdt/";
        }
        
        $filename = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $uploadOk = 1;

        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check === false) {
            $error_msg = "File is not an image.";
            $uploadOk = 0;
        }

        if (file_exists($target_file)) {
            $error_msg = "Sorry, file already exists.";
            $uploadOk = 0;
        }

        if ($_FILES["image"]["size"] > 5000000) {
            $error_msg = "Sorry, your file is too large (max 5MB).";
            $uploadOk = 0;
        }

        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
            $error_msg = "Sorry, only JPG, JPEG, PNG files are allowed.";
            $uploadOk = 0;
        }

        if ($uploadOk == 1) {
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO images_usdt (filename) VALUES (?)");
                    $stmt->execute([$filename]);
                    $success_msg = "USDT QR image uploaded and recorded successfully.";
                    log_activity($pdo, $_SESSION['unohs'], 'upload_usdt_qr', null, "Uploaded USDT QR: $filename");
                } catch (\Exception $e) {
                    $error_msg = "Database record failed: " . $e->getMessage();
                }
            } else {
                $error_msg = "Error moving uploaded file. Please ensure upload directory is writable.";
            }
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['upiid']) && !empty($_POST['upiid'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error_msg = 'CSRF token validation failed.';
    } else {
        $active_image = $_POST['upiid'];
        try {
            $pdo->beginTransaction();
            $pdo->exec("UPDATE images_usdt SET status = '0'");
            $stmt = $pdo->prepare("UPDATE images_usdt SET status = '1' WHERE filename = ?");
            $stmt->execute([$active_image]);
            $pdo->commit();
            $success_msg = "Active USDT QR image updated successfully.";
            log_activity($pdo, $_SESSION['unohs'], 'set_active_usdt_qr', null, "Set active USDT QR: $active_image");
        } catch (\Exception $e) {
            $pdo->rollBack();
            $error_msg = "Failed to update active USDT QR: " . $e->getMessage();
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM images_usdt WHERE status = '0' OR status = '1' ORDER BY id DESC");
    $images_list = $stmt->fetchAll();
} catch (\Exception $e) {
    $images_list = [];
    $error_msg = "Failed to fetch USDT images list: " . $e->getMessage();
}
?>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4 text-indigo">Upload USDT QR Code Image</h5>
            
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

            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <div class="mb-4">
                    <label for="image" class="form-label text-muted small fw-semibold">SELECT USDT QR IMAGE FILE</label>
                    <input type="file" class="form-control form-glass text-light py-2.5" id="image" name="image" required>
                    <div class="form-text text-muted small mt-2">Only JPG, JPEG, or PNG files under 5MB are allowed.</div>
                </div>
                <button type="submit" class="btn btn-indigo w-100 py-2.5">
                    <i class="mdi mdi-upload me-1"></i>Upload USDT QR Image
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4 text-indigo">Select Active USDT QR Image</h5>
            
            <form action="" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                
                <div class="mb-4">
                    <label class="form-label text-muted small fw-semibold d-block mb-3">SELECT ACTIVE QR CODE</label>
                    <div class="d-flex flex-column gap-3">
                        <?php if (count($images_list) > 0): ?>
                            <?php foreach ($images_list as $row): ?>
                                <div class="form-check custom-radio">
                                    <input class="form-check-input" type="radio" name="upiid" id="img_<?php echo $row['id']; ?>" value="<?php echo xss_escape($row['filename']); ?>" <?php echo ($row['status'] == '1') ? 'checked' : ''; ?>>
                                    <label class="form-check-label text-light ms-2 d-flex align-items-center justify-content-between w-100" for="img_<?php echo $row['id']; ?>">
                                        <span class="text-truncate"><?php echo xss_escape($row['filename']); ?></span>
                                        <div class="d-flex align-items-center gap-2">
                                            <a href="../public_html/images_usdt/<?php echo xss_escape($row['filename']); ?>" target="_blank" class="btn btn-sm btn-link text-indigo p-0 me-2">
                                                <i class="mdi mdi-eye me-1"></i>View Image
                                            </a>
                                            <?php if ($row['status'] == '1'): ?>
                                                <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-10 py-1 px-2 flex-shrink-0">Active</span>
                                            <?php endif; ?>
                                        </div>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted small">No USDT QR code images uploaded yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if (count($images_list) > 0): ?>
                    <button type="submit" class="btn btn-indigo w-100 py-2.5">
                        <i class="mdi mdi-content-save me-1"></i>Save Active QR Image
                    </button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>
