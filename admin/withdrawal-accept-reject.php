<?php
// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: manage_withdraw.php?msg=invalid_id");
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            shonu_subjects.mobile,
            shonu_subjects.email,
            khate.phalanubhavi,
            khate.kod,
            khate.khatehesaru,
            khate.khatesankhye,
            hintegedukolli.shonu,
            hintegedukolli.motta,
            hintegedukolli.sthiti,
            hintegedukolli.dinankavannuracisi,
            khate.phalanubhavi AS beneficiaryName,
            bankcard.type AS payoutType,
            khate.khatesankhye AS accountNumber,
            khate.kod AS ifscCode,
            hintegedukolli.dharavahi
        FROM hintegedukolli
        LEFT JOIN shonu_subjects ON shonu_subjects.id = hintegedukolli.balakedara
        LEFT JOIN khate ON khate.shonu = hintegedukolli.khateshonu
        LEFT JOIN bankcard ON bankcard.id = hintegedukolli.khateshonu
        WHERE hintegedukolli.shonu = ?
        LIMIT 1
    ");
    $stmt->execute([$id]);
    $Result = $stmt->fetch();

    if (!$Result) {
        header("Location: manage_withdraw.php?msg=not_found");
        exit;
    }
} catch (\Exception $e) {
    error_log("Error loading withdrawal review: " . $e->getMessage());
    die("Database transaction check failed.");
}

$page_title = 'Review Payout Request';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include page layout view
include __DIR__ . '/pages/withdrawal-accept-reject.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>