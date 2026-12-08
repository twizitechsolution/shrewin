<?php
// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verify_csrf_token($token)) {
        die("Security validation failed.");
    }

    $serial = trim($_POST['serial'] ?? '');
    $maxusers = trim($_POST['maxusers'] ?? '');

    if (!empty($serial) && !empty($maxusers)) {
        try {
            $pdo->beginTransaction();

            // Check duplicate username
            $stmt_check = $pdo->prepare("SELECT COUNT(*) AS cnt FROM `nirvahaka_shonu` WHERE `nirvahaka_hesaru` = ?");
            $stmt_check->execute([$serial]);
            $exists = intval($stmt_check->fetch()['cnt'] ?? 0);

            if ($exists == 0) {
                $dashboard = isset($_POST['dashboard']) ? 1 : 0;
                $wingomanager = isset($_POST['wingomanager']) ? 1 : 0;
                $k3manager = isset($_POST['k3manager']) ? 1 : 0;
                $d5manager = isset($_POST['d5manager']) ? 1 : 0;
                $finance = isset($_POST['finance']) ? 1 : 0;
                $managegame = isset($_POST['managegame']) ? 1 : 0;
                $support = isset($_POST['support']) ? 1 : 0;
                $status = 1;

                // Hash password securely with bcrypt
                $hashed = password_hash($maxusers, PASSWORD_BCRYPT);

                $stmt_insert = $pdo->prepare("
                    INSERT INTO nirvahaka_shonu 
                    (hesaru, nirvahaka_hesaru, guptapada, sthiti, dashboard, wingomanager, k3manager, 5dmanager, finance, managegame, support) 
                    VALUES 
                    (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt_insert->execute([
                    $serial, $serial, $hashed, $status, $dashboard, $wingomanager, $k3manager, $d5manager, $finance, $managegame, $support
                ]);

                log_activity($pdo, $_SESSION['unohs'], "add_subadmin", null, "Created subadmin: $serial");

                $pdo->commit();
                echo '<script type="text/JavaScript"> alert("Admin Added Successfully!"); </script>';
            } else {
                $pdo->rollBack();
                echo '<script type="text/JavaScript"> alert("Duplicate Username - subadmin already exists."); </script>';
            }
        } catch (\Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("Error in addadmin.php subadmin insertion: " . $e->getMessage());
            echo '<script type="text/JavaScript"> alert("A system error occurred."); </script>';
        }
    } else {
        echo '<script type="text/JavaScript"> alert("Please enter both username and password."); </script>';
    }
}

$page_title = 'Sub-Admins Manager';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include page layout view
include __DIR__ . '/pages/addadmin.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>