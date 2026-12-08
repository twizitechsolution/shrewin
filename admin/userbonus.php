<?php
// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// Bonus type mapping (uncommented all types for admin usage)
$bonusTypes = [
    3   => "Red envelope",
    8   => "Agent red envelope recharge",
    10  => "Recharge gift",
    13  => "Bonus recharge",
    14  => "First full gift",
    20  => "Invite bonus",
    25  => "Card binding gift",
    107 => "Weekly Awards",
    124 => "Agent Bonus",
    118 => "Daily Awards",
    117 => "New members play bonus",
    115 => "Return Awards",
];

function addBonus($pdo, $userId, $type, $amount, $remark, $bonusTypes) {
    $tableNames = [
        3   => "hodike_balakedara",
        8   => "agent_red_envelope_recharge_table",
        10  => "recharge_gift_table",
        13  => "bonus_recharge_table",
        14  => "first_full_gift_table",
        20  => "invite_bonus_table",
        25  => "card_binding_gift_table",
        107 => "weekly_awards_table",
        124 => "agent_bonus_table",
        118 => "daily_awards_table",
        117 => "new_members_bonus_table",
        115 => "return_awards_table",
    ];

    if (!isset($tableNames[$type])) {
        return "Invalid bonus type.";
    }

    $tableName = $tableNames[$type];
    $date = date("Y-m-d H:i:s");
    $serial = "Imitator";

    try {
        $pdo->beginTransaction();

        // 1. Insert into bonus table
        $stmt = $pdo->prepare("INSERT INTO `$tableName` (userkani, price, serial, shonu, remark) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $amount, $serial, $date, $remark]);

        // 2. Lock user wallet row and fetch current balance
        $stmt_wal = $pdo->prepare("SELECT motta FROM `shonu_kaichila` WHERE `balakedara` = ? FOR UPDATE");
        $stmt_wal->execute([$userId]);
        $row = $stmt_wal->fetch();

        if (!$row) {
            $pdo->rollBack();
            return "Error: User wallet profile not found.";
        }

        $current_wallet = safe_amount($row['motta'] ?? 0);
        $new_wallet = $current_wallet + $amount;

        // 3. Update user wallet balance
        $stmt_up_wal = $pdo->prepare("UPDATE `shonu_kaichila` SET `motta` = ? WHERE `balakedara` = ?");
        $stmt_up_wal->execute([$new_wallet, $userId]);

        // 4. Log admin action
        log_activity($pdo, $_SESSION['unohs'], "award_bonus", $userId, "Awarded " . ($bonusTypes[$type] ?? 'Bonus') . " value: $amount, Remark: $remark");

        $pdo->commit();
        return "Bonus successfully added.";
    } catch (\Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Error awarding bonus: " . $e->getMessage());
        return "System error: " . $e->getMessage();
    }
}

// Input handling
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verify_csrf_token($token)) {
        die("Security validation failed.");
    }

    $userId = intval($_POST['user_id']);
    $type = intval($_POST['type']);
    $amount = floatval($_POST['amount']);
    $remark = trim($_POST['remark'] ?? '');

    if ($userId > 0 && $type > 0 && $amount > 0) {
        $result = addBonus($pdo, $userId, $type, $amount, $remark, $bonusTypes);
        echo '<script>alert("Success! ' . str_replace('"', '\"', trim($result)) . '"); window.location.href="userbonus.php";</script>';
        exit;
    } else {
        echo '<script>alert("Error! Please provide valid inputs.");</script>';
    }
}

$page_title = 'User Bonus Manager';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include view layout
include __DIR__ . '/pages/userbonus.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>