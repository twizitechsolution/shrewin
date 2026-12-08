<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

$periodid = trim($_POST['periodid'] ?? '');
$actiontype = trim($_POST['actiontype'] ?? '');

$table_bets = 'bajikattuttate_trx10';
$table_manual = 'hastacalita_phalitansa_trx10';

if ($actiontype == 'getdata' && $periodid !== '') {
    try {
        // Fetch bet volume per choice for the period
        $stmt = $pdo->prepare("
            SELECT 
                SUM(CASE WHEN ojana = '11' THEN ketebida ELSE 0 END) as green,
                SUM(CASE WHEN ojana = '10' THEN ketebida ELSE 0 END) as red,
                SUM(CASE WHEN ojana = '12' THEN ketebida ELSE 0 END) as violet,
                SUM(CASE WHEN ojana = '13' THEN ketebida ELSE 0 END) as big,
                SUM(CASE WHEN ojana = '14' THEN ketebida ELSE 0 END) as small,
                SUM(CASE WHEN ojana = '0' THEN ketebida ELSE 0 END) as n0,
                SUM(CASE WHEN ojana = '1' THEN ketebida ELSE 0 END) as n1,
                SUM(CASE WHEN ojana = '2' THEN ketebida ELSE 0 END) as n2,
                SUM(CASE WHEN ojana = '3' THEN ketebida ELSE 0 END) as n3,
                SUM(CASE WHEN ojana = '4' THEN ketebida ELSE 0 END) as n4,
                SUM(CASE WHEN ojana = '5' THEN ketebida ELSE 0 END) as n5,
                SUM(CASE WHEN ojana = '6' THEN ketebida ELSE 0 END) as n6,
                SUM(CASE WHEN ojana = '7' THEN ketebida ELSE 0 END) as n7,
                SUM(CASE WHEN ojana = '8' THEN ketebida ELSE 0 END) as n8,
                SUM(CASE WHEN ojana = '9' THEN ketebida ELSE 0 END) as n9
            FROM `$table_bets`
            WHERE `kalaparichaya` = ?
        ");
        $stmt->execute([$periodid]);
        $bets = $stmt->fetch();

        $green = floatval($bets['green'] ?? 0);
        $red = floatval($bets['red'] ?? 0);
        $violet = floatval($bets['violet'] ?? 0);
        $big = floatval($bets['big'] ?? 0);
        $small = floatval($bets['small'] ?? 0);
        
        $numbers = [];
        for ($i = 0; $i <= 9; $i++) {
            $numbers[$i] = floatval($bets['n' . $i] ?? 0);
        }

        // Helper function to calculate net win payout (with 2% fee deducted)
        $net = function($amount) {
            return $amount - ($amount * 0.02);
        };

        // Helper to count distinct users for given choice IDs
        $getUserCount = function($choices) use ($pdo, $periodid, $table_bets) {
            $in_clause = implode(',', array_map('intval', $choices));
            $q = $pdo->prepare("SELECT COUNT(DISTINCT byabaharkarta) as cnt FROM `$table_bets` WHERE `kalaparichaya` = ? AND `ojana` IN ($in_clause)");
            $q->execute([$periodid]);
            return intval($q->fetch()['cnt'] ?? 0);
        };

        // Fetch forced prediction numbers list
        $stmt_manual = $pdo->query("SELECT sankhye, banna, sthiti FROM `$table_manual` ORDER BY sankhye ASC");
        while ($row = $stmt_manual->fetch()) {
            $num = intval($row['sankhye']);
            $color = $row['banna'];
            
            $totalusernumber = 0;
            $total_payout = 0.00;
            $real_bet = $net($numbers[$num]);

            if (in_array($num, [1, 3, 7, 9])) {
                // Green numbers
                $totalusernumber = $getUserCount([11, $num]);
                $green_payout = $net($green) * 2;
                $small_or_big_payout = in_array($num, [1, 3]) ? $net($small) * 2 : $net($big) * 2;
                $number_payout = $net($numbers[$num]) * 9;
                $total_payout = $green_payout + $small_or_big_payout + $number_payout;
            } else if (in_array($num, [2, 4, 6, 8])) {
                // Red numbers
                $totalusernumber = $getUserCount([10, $num]);
                $red_payout = $net($red) * 2;
                $small_or_big_payout = in_array($num, [2, 4]) ? $net($small) * 2 : $net($big) * 2;
                $number_payout = $net($numbers[$num]) * 9;
                $total_payout = $red_payout + $small_or_big_payout + $number_payout;
            } else if ($num === 0) {
                // Red + Violet
                $totalusernumber = $getUserCount([10, 12, 0]);
                $red_payout = $net($red) * 1.5;
                $violet_payout = $net($violet) * 4.5;
                $small_payout = $net($small) * 2;
                $number_payout = $net($numbers[0]) * 9;
                $total_payout = $red_payout + $violet_payout + $small_payout + $number_payout;
            } else if ($num === 5) {
                // Green + Violet
                $totalusernumber = $getUserCount([11, 12, 5]);
                $green_payout = $net($green) * 1.5;
                $violet_payout = $net($violet) * 4.5;
                $big_payout = $net($big) * 2;
                $number_payout = $net($numbers[5]) * 9;
                $total_payout = $green_payout + $violet_payout + $big_payout + $number_payout;
            }

            ?>
            <tr>
                <td><span class="badge bg-secondary"><?php echo xss_escape($color); ?></span></td>
                <td><strong><?php echo $num; ?></strong></td>
                <td><?php echo number_format($real_bet, 2); ?></td>
                <td><?php echo $totalusernumber; ?></td>
                <td><?php echo number_format($total_payout, 2); ?></td>
            </tr>
            <?php
        }
    } catch (\Exception $e) {
        error_log("Error in mottavannupadeyiri_trx_zehn.php calculation: " . $e->getMessage());
    }
} else if ($actiontype == 'refreshtdata') {
    try {
        $pdo->query("UPDATE `$table_manual` SET sthiti = '0'");
        $stmt_manual = $pdo->query("SELECT banna, sankhye FROM `$table_manual` ORDER BY sankhye ASC");
        while ($dhadi = $stmt_manual->fetch()) {
            ?>
            <tr>
                <td><span class="badge bg-secondary"><?php echo xss_escape($dhadi["banna"]); ?></span></td>
                <td><strong><?php echo $dhadi["sankhye"]; ?></strong></td>
                <td class="text-orange">wait..</td>
                <td class="text-orange">wait..</td>
                <td class="text-orange">wait..</td>
            </tr>                       
            <?php 
        }
    } catch (\Exception $e) {
        error_log("Error in mottavannupadeyiri_trx_zehn.php reset: " . $e->getMessage());
    }
}
?>
