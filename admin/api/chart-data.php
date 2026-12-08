<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json');

// Enable error logging privately and clear buffer
ini_set('display_errors', 0);
ob_clean();

try {
    $dates = [];
    $deposits = [];
    $withdrawals = [];
    $profits = [];

    // Generate last 7 days list
    for ($i = 6; $i >= 0; $i--) {
        $dates[] = date('Y-m-d', strtotime("-$i days"));
    }

    foreach ($dates as $date) {
        // Fetch approved deposits for this date (excluding demo users)
        $stmt_dep = $pdo->prepare("
            SELECT SUM(motta) AS total 
            FROM thevani 
            WHERE sthiti = '1' 
              AND balakedara NOT IN (SELECT balakedara FROM demo WHERE sthiti = '1') 
              AND DATE(dinankavannuracisi) = ?
        ");
        $stmt_dep->execute([$date]);
        $row_dep = $stmt_dep->fetch();
        $deposits[] = safe_amount($row_dep['total'] ?? 0);

        // Fetch approved withdrawals for this date (excluding demo users)
        $stmt_with = $pdo->prepare("
            SELECT SUM(motta) AS total 
            FROM hintegedukolli 
            WHERE sthiti = '1' 
              AND balakedara NOT IN (SELECT balakedara FROM demo WHERE sthiti = '1') 
              AND DATE(dinankavannuracisi) = ?
        ");
        $stmt_with->execute([$date]);
        $row_with = $stmt_with->fetch();
        $withdrawals[] = safe_amount($row_with['total'] ?? 0);

        // Fetch total bet and total win for profits calculation
        $tables = [
            'bajikattuttate', 'bajikattuttate_drei', 'bajikattuttate_funf', 'bajikattuttate_zehn',
            'bajikattuttate_kemuru', 'bajikattuttate_kemuru_drei', 'bajikattuttate_kemuru_funf', 'bajikattuttate_kemuru_zehn',
            'bajikattuttate_aidudi', 'bajikattuttate_aidudi_drei', 'bajikattuttate_aidudi_funf', 'bajikattuttate_aidudi_zehn',
            'bajikattuttate_trx', 'bajikattuttate_trx3', 'bajikattuttate_trx5', 'bajikattuttate_trx10'
        ];

        $total_bets = 0.00;
        $total_wins = 0.00;

        foreach ($tables as $table) {
            // Bets
            $stmt_b = $pdo->prepare("
                SELECT SUM(ketebida) AS total 
                FROM `$table` 
                WHERE byabaharkarta NOT IN (SELECT balakedara FROM demo WHERE sthiti = '1') 
                  AND DATE(tiarikala) = ?
            ");
            $stmt_b->execute([$date]);
            $r_b = $stmt_b->fetch();
            $total_bets += safe_amount($r_b['total'] ?? 0);

            // Wins
            $stmt_w = $pdo->prepare("
                SELECT SUM(sesabida) AS total 
                FROM `$table` 
                WHERE phalaphala = 'gagner' 
                  AND byabaharkarta NOT IN (SELECT balakedara FROM demo WHERE sthiti = '1') 
                  AND DATE(tiarikala) = ?
            ");
            $stmt_w->execute([$date]);
            $r_w = $stmt_w->fetch();
            $total_wins += safe_amount($r_w['total'] ?? 0);
        }

        $profits[] = $total_bets - $total_wins;
    }

    // Format human-readable labels for charts (e.g. "Jun 04")
    $labels = [];
    foreach ($dates as $date) {
        $labels[] = date('M d', strtotime($date));
    }

    echo json_encode([
        'success' => true,
        'labels' => $labels,
        'deposits' => $deposits,
        'withdrawals' => $withdrawals,
        'profits' => $profits
    ]);

} catch (\Exception $e) {
    error_log("Error in api/chart-data.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error compiling analytics records.'
    ]);
}
?>
