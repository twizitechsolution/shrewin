<?php
// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

function generateRandomSerial($length = 32) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, $charactersLength - 1)];
    }
    return $randomString;
}

// Handling form submission to generate codes
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['maxserials']) && isset($_POST['maxusers']) && isset($_POST['price'])) {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verify_csrf_token($token)) {
        die("Security validation failed.");
    }

    $maxserials = intval($_POST['maxserials']);
    $maxusers = intval($_POST['maxusers']);
    $price = safe_amount($_POST['price']);
    $remark = trim($_POST['remark'] ?? '');

    if ($maxserials > 50) {
        echo '<script>alert("You can only generate a maximum of 50 serial numbers.");</script>';
    } else {
        $totalusers = 0;
        $createdate = date("Y-m-d H:i");
        $status = 1;
        $generatedSerials = [];

        try {
            $pdo->beginTransaction();
            for ($i = 0; $i < $maxserials; $i++) {
                $newSerial = generateRandomSerial();
                $generatedSerials[] = $newSerial;

                $stmt_insert = $pdo->prepare("
                    INSERT INTO hodike_nirvahaka 
                    (enserie, utilisateurmax, prix, nombredutilisateurs, creerunrendezvous, shonu, remark) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt_insert->execute([$newSerial, $maxusers, $price, $totalusers, $createdate, $status, $remark]);
            }
            log_activity($pdo, $_SESSION['unohs'], "generate_gift_codes", null, "Generated $maxserials gift codes of value $price");
            $pdo->commit();
            $generatedSerialsJson = json_encode($generatedSerials);
        } catch (\Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("Error generating gift codes: " . $e->getMessage());
            echo '<script>alert("System error generating gift codes.");</script>';
        }
    }
}

// Handling deletion of serials
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_serial'])) {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verify_csrf_token($token)) {
        die("Security validation failed.");
    }

    $serialToDelete = trim($_POST['delete_serial']);
    try {
        $stmt_del = $pdo->prepare("DELETE FROM hodike_nirvahaka WHERE enserie = ?");
        $stmt_del->execute([$serialToDelete]);
        log_activity($pdo, $_SESSION['unohs'], "delete_gift_code", null, "Deleted gift code: $serialToDelete");
        header("Location: addgiftcode.php");
        exit;
    } catch (\Exception $e) {
        error_log("Error deleting gift code: " . $e->getMessage());
    }
}

// Pagination Setup
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

try {
    // Fetch history of generated codes
    $historyResult = $pdo->prepare("SELECT * FROM hodike_nirvahaka ORDER BY creerunrendezvous DESC LIMIT ? OFFSET ?");
    $historyResult->bindValue(1, $limit, PDO::PARAM_INT);
    $historyResult->bindValue(2, $offset, PDO::PARAM_INT);
    $historyResult->execute();

    // Count total records for pagination
    $totalQuery = $pdo->query("SELECT COUNT(*) AS total FROM hodike_nirvahaka");
    $totalRecords = intval($totalQuery->fetch()['total'] ?? 0);
    $totalPages = ceil($totalRecords / $limit);
} catch (\Exception $e) {
    error_log("Error fetching gift code history: " . $e->getMessage());
    $totalPages = 0;
}

$page_title = 'Gift Codes Generator';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include page layout view
include __DIR__ . '/pages/addgiftcode.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>
