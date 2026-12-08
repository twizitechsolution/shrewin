<?php
/**
 * Drim1 - Unified Game Outcome Controller API
 * Provides real-time liability matrix, countdown calculation,
 * and 1-click outcome override for WinGo, TRX, K3, and 5D.
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['unohs'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$game = $_POST['game'] ?? $_GET['game'] ?? 'wingo_1m';

// Game Configuration Mapping
$game_configs = [
    'wingo_1m' => [
        'title' => 'WinGo 1 Min',
        'type' => 'wingo',
        'interval' => 60,
        'period_table' => 'gelluonduhogu',
        'bet_table' => 'bajikattuttate',
        'manual_table' => 'hastacalita_phalitansa'
    ],
    'wingo_3m' => [
        'title' => 'WinGo 3 Min',
        'type' => 'wingo',
        'interval' => 180,
        'period_table' => 'gelluonduhogu_drei',
        'bet_table' => 'bajikattuttate_drei',
        'manual_table' => 'hastacalita_phalitansa_drei'
    ],
    'wingo_5m' => [
        'title' => 'WinGo 5 Min',
        'type' => 'wingo',
        'interval' => 300,
        'period_table' => 'gelluonduhogu_funf',
        'bet_table' => 'bajikattuttate_funf',
        'manual_table' => 'hastacalita_phalitansa_funf'
    ],
    'wingo_10m' => [
        'title' => 'WinGo 10 Min',
        'type' => 'wingo',
        'interval' => 600,
        'period_table' => 'gelluonduhogu_zehn',
        'bet_table' => 'bajikattuttate_zehn',
        'manual_table' => 'hastacalita_phalitansa_zehn'
    ],
    'trx_1m' => [
        'title' => 'TRX 1 Min',
        'type' => 'trx',
        'interval' => 60,
        'period_table' => 'gelluonduhogu_trx',
        'bet_table' => 'bajikattuttate_trx',
        'manual_table' => 'hastacalita_phalitansa_trx'
    ],
    'trx_3m' => [
        'title' => 'TRX 3 Min',
        'type' => 'trx',
        'interval' => 180,
        'period_table' => 'gelluonduhogu_trx3',
        'bet_table' => 'bajikattuttate_trx3',
        'manual_table' => 'hastacalita_phalitansa_trx_drei'
    ],
    'trx_5m' => [
        'title' => 'TRX 5 Min',
        'type' => 'trx',
        'interval' => 300,
        'period_table' => 'gelluonduhogu_trx5',
        'bet_table' => 'bajikattuttate_trx5',
        'manual_table' => 'hastacalita_phalitansa_trx_funf'
    ],
    'trx_10m' => [
        'title' => 'TRX 10 Min',
        'type' => 'trx',
        'interval' => 600,
        'period_table' => 'gelluonduhogu_trx10',
        'bet_table' => 'bajikattuttate_trx10',
        'manual_table' => 'hastacalita_phalitansa_trx_zehn'
    ],
    'k3_1m' => [
        'title' => 'K3 1 Min',
        'type' => 'k3',
        'interval' => 60,
        'period_table' => 'gelluonduhogu_kemuru',
        'bet_table' => 'bajikattuttate_kemuru',
        'manual_table' => 'hastacalita_phalitansa_kemeru'
    ],
    'k3_3m' => [
        'title' => 'K3 3 Min',
        'type' => 'k3',
        'interval' => 180,
        'period_table' => 'gelluonduhogu_kemuru_drei',
        'bet_table' => 'bajikattuttate_kemuru_drei',
        'manual_table' => 'hastacalita_phalitansa_kemeru_drei'
    ],
    'k3_5m' => [
        'title' => 'K3 5 Min',
        'type' => 'k3',
        'interval' => 300,
        'period_table' => 'gelluonduhogu_kemuru_funf',
        'bet_table' => 'bajikattuttate_kemuru_funf',
        'manual_table' => 'hastacalita_phalitansa_kemeru_funf'
    ],
    'k3_10m' => [
        'title' => 'K3 10 Min',
        'type' => 'k3',
        'interval' => 600,
        'period_table' => 'gelluonduhogu_kemuru_zehn',
        'bet_table' => 'bajikattuttate_kemuru_zehn',
        'manual_table' => 'hastacalita_phalitansa_kemeru_zehn'
    ],
    '5d_1m' => [
        'title' => '5D 1 Min',
        'type' => '5d',
        'interval' => 60,
        'period_table' => 'gelluonduhogu_aidudi',
        'bet_table' => 'bajikattuttate_aidudi',
        'manual_table' => 'hastacalita_phalitansa_aidudi'
    ],
    '5d_3m' => [
        'title' => '5D 3 Min',
        'type' => '5d',
        'interval' => 180,
        'period_table' => 'gelluonduhogu_aidudi_drei',
        'bet_table' => 'bajikattuttate_aidudi_drei',
        'manual_table' => 'hastacalita_phalitansa_aidudi_drei'
    ],
    '5d_5m' => [
        'title' => '5D 5 Min',
        'type' => '5d',
        'interval' => 300,
        'period_table' => 'gelluonduhogu_aidudi_funf',
        'bet_table' => 'bajikattuttate_aidudi_funf',
        'manual_table' => 'hastacalita_phalitansa_aidudi_funf'
    ],
    '5d_10m' => [
        'title' => '5D 10 Min',
        'type' => '5d',
        'interval' => 600,
        'period_table' => 'gelluonduhogu_aidudi_zehn',
        'bet_table' => 'bajikattuttate_aidudi_zehn',
        'manual_table' => 'hastacalita_phalitansa_aidudi_zehn'
    ]
];

if (!isset($game_configs[$game])) {
    echo json_encode(['success' => false, 'error' => 'Invalid game selected']);
    exit;
}

$cfg = $game_configs[$game];

try {
    if ($action === 'set_outcome') {
        $token = $_POST['csrf_token'] ?? '';
        if (!verify_csrf_token($token)) {
            echo json_encode(['success' => false, 'error' => 'Security token invalid']);
            exit;
        }

        $outcome = isset($_POST['outcome']) ? intval($_POST['outcome']) : -1;
        if ($outcome < 0 || $outcome > 9) {
            echo json_encode(['success' => false, 'error' => 'Outcome must be between 0 and 9']);
            exit;
        }

        $manual_table = $cfg['manual_table'];
        $pdo->beginTransaction();
        $pdo->query("UPDATE `{$manual_table}` SET `sthiti` = '0'");
        $stmt = $pdo->prepare("UPDATE `{$manual_table}` SET `sthiti` = '1' WHERE `sankhye` = ?");
        $stmt->execute([$outcome]);
        $pdo->commit();

        log_activity($pdo, $_SESSION['unohs'], "set_outcome", null, "Forced game {$cfg['title']} outcome to {$outcome}");
        echo json_encode(['success' => true, 'message' => "Successfully forced result to {$outcome}"]);
        exit;
    }

    if ($action === 'reset_outcome') {
        $token = $_POST['csrf_token'] ?? '';
        if (!verify_csrf_token($token)) {
            echo json_encode(['success' => false, 'error' => 'Security token invalid']);
            exit;
        }

        $manual_table = $cfg['manual_table'];
        $pdo->query("UPDATE `{$manual_table}` SET `sthiti` = '0'");

        log_activity($pdo, $_SESSION['unohs'], "reset_outcome", null, "Reset game {$cfg['title']} outcome to Auto Mode");
        echo json_encode(['success' => true, 'message' => 'Reset to Auto Mode. Platform will declare optimal house profit.']);
        exit;
    }

    if ($action === 'get_state') {
        // Fetch active period ID
        $period_table = $cfg['period_table'];
        $bet_table = $cfg['bet_table'];
        $manual_table = $cfg['manual_table'];

        $stmt = $pdo->query("SELECT atadaaidi FROM `{$period_table}` ORDER BY kramasankhye DESC LIMIT 1");
        $period_row = $stmt->fetch();
        $period_id = $period_row['atadaaidi'] ?? 'N/A';

        // Check manual override state
        $stmt_man = $pdo->query("SELECT sankhye FROM `{$manual_table}` WHERE `sthiti` = '1' LIMIT 1");
        $man_row = $stmt_man->fetch();
        $manual_active = $man_row ? true : false;
        $manual_number = $man_row ? intval($man_row['sankhye']) : null;

        // Calculate countdown
        $now = time();
        $interval = $cfg['interval'];
        $remaining = $interval - ($now % $interval);

        // Fetch betting summary for active period
        $total_bets = 0.00;
        $total_players = 0;
        $bet_totals = array_fill(0, 15, 0.00); // ojana 0-9 (numbers), 10 (red), 11 (green), 12 (violet), 13 (big), 14 (small)

        if ($period_id !== 'N/A') {
            $stmt_summary = $pdo->prepare("
                SELECT ojana, SUM(ketebida) as sum_bet, COUNT(DISTINCT byabaharkarta) as players
                FROM `{$bet_table}`
                WHERE kalaparichaya = ?
                GROUP BY ojana
            ");
            $stmt_summary->execute([$period_id]);
            $rows = $stmt_summary->fetchAll();

            foreach ($rows as $r) {
                $oj = intval($r['ojana']);
                $sum = floatval($r['sum_bet']);
                if ($oj >= 0 && $oj <= 14) {
                    $bet_totals[$oj] = $sum;
                }
                $total_bets += $sum;
            }

            $stmt_ply = $pdo->prepare("SELECT COUNT(DISTINCT byabaharkarta) as total_ply FROM `{$bet_table}` WHERE kalaparichaya = ?");
            $stmt_ply->execute([$period_id]);
            $total_players = intval($stmt_ply->fetch()['total_ply'] ?? 0);
        }

        // Calculate liability per number 0 to 9 using the official formula
        // Formula accounts for 2% house fee deduction on payout base: (ketebida - 2%)
        $matrix = [];
        $min_payout = PHP_FLOAT_MAX;
        $best_number = 0;

        for ($num = 0; $num <= 9; $num++) {
            $direct_bet = $bet_totals[$num];
            // Net bet after fee
            $direct_payout = ($direct_bet * 0.98) * 9.0;

            // Color liability
            $color_payout = 0.0;
            if ($num === 0) {
                // Red + Violet
                $color_payout = (($bet_totals[10] * 0.98) * 1.5) + (($bet_totals[12] * 0.98) * 4.5);
                $size_payout = ($bet_totals[14] * 0.98) * 2.0; // Small
                $colors = 'Red + Violet';
                $badge_color = 'bg-purple-danger';
            } elseif ($num === 5) {
                // Green + Violet
                $color_payout = (($bet_totals[11] * 0.98) * 1.5) + (($bet_totals[12] * 0.98) * 4.5);
                $size_payout = ($bet_totals[13] * 0.98) * 2.0; // Big
                $colors = 'Green + Violet';
                $badge_color = 'bg-purple-success';
            } elseif ($num % 2 === 0) {
                // Pure Red (2, 4, 6, 8)
                $color_payout = ($bet_totals[10] * 0.98) * 2.0;
                $size_payout = ($num >= 5) ? (($bet_totals[13] * 0.98) * 2.0) : (($bet_totals[14] * 0.98) * 2.0);
                $colors = 'Red';
                $badge_color = 'bg-danger';
            } else {
                // Pure Green (1, 3, 7, 9)
                $color_payout = ($bet_totals[11] * 0.98) * 2.0;
                $size_payout = ($num >= 5) ? (($bet_totals[13] * 0.98) * 2.0) : (($bet_totals[14] * 0.98) * 2.0);
                $colors = 'Green';
                $badge_color = 'bg-success';
            }

            $total_payout = round($direct_payout + $color_payout + $size_payout, 2);
            $house_profit = round($total_bets - $total_payout, 2);

            if ($total_payout < $min_payout) {
                $min_payout = $total_payout;
                $best_number = $num;
            }

            $matrix[$num] = [
                'number' => $num,
                'color_text' => $colors,
                'badge_color' => $badge_color,
                'size' => ($num >= 5) ? 'Big' : 'Small',
                'direct_bet' => round($direct_bet, 2),
                'total_payout' => $total_payout,
                'house_profit' => $house_profit,
                'is_locked' => ($manual_active && $manual_number === $num)
            ];
        }

        // Assign risk labels
        foreach ($matrix as $n => &$item) {
            if ($n === $best_number) {
                $item['risk_label'] = 'BEST HOUSE PROFIT';
                $item['risk_badge'] = 'badge-profit-safe';
            } elseif ($item['house_profit'] >= 0) {
                $item['risk_label'] = 'MODERATE';
                $item['risk_badge'] = 'badge-profit-mod';
            } else {
                $item['risk_label'] = 'HIGH RISK (LOSS)';
                $item['risk_badge'] = 'badge-profit-risk';
            }
        }
        unset($item);

        // Fetch top 10 recent bets in this round
        $recent_bets = [];
        if ($period_id !== 'N/A') {
            $stmt_rec = $pdo->prepare("
                SELECT b.byabaharkarta, b.ojana, b.ketebida, b.tiarikala, u.mobile
                FROM `{$bet_table}` b
                LEFT JOIN shonu_subjects u ON b.byabaharkarta = u.id
                WHERE b.kalaparichaya = ?
                ORDER BY b.parichaya DESC
                LIMIT 10
            ");
            $stmt_rec->execute([$period_id]);
            $raw_bets = $stmt_rec->fetchAll();

            $oj_names = [
                0 => '0 (Red/Vio)', 1 => '1 (Green)', 2 => '2 (Red)', 3 => '3 (Green)',
                4 => '4 (Red)', 5 => '5 (Grn/Vio)', 6 => '6 (Red)', 7 => '7 (Green)',
                8 => '8 (Red)', 9 => '9 (Green)', 10 => 'Red', 11 => 'Green',
                12 => 'Violet', 13 => 'Big', 14 => 'Small'
            ];

            foreach ($raw_bets as $rb) {
                $recent_bets[] = [
                    'user_id' => $rb['byabaharkarta'],
                    'mobile' => substr($rb['mobile'] ?? 'N/A', 0, 3) . '****' . substr($rb['mobile'] ?? '0000', -3),
                    'selection' => $oj_names[intval($rb['ojana'])] ?? ('Opt ' . $rb['ojana']),
                    'amount' => floatval($rb['ketebida']),
                    'time' => date('H:i:s', strtotime($rb['tiarikala']))
                ];
            }
        }

        echo json_encode([
            'success' => true,
            'game' => $game,
            'title' => $cfg['title'],
            'period_id' => $period_id,
            'interval' => $interval,
            'remaining_seconds' => $remaining,
            'manual_active' => $manual_active,
            'manual_number' => $manual_number,
            'total_bets' => round($total_bets, 2),
            'total_players' => $total_players,
            'best_number' => $best_number,
            'color_bets' => [
                'red' => round($bet_totals[10], 2),
                'green' => round($bet_totals[11], 2),
                'violet' => round($bet_totals[12], 2),
                'big' => round($bet_totals[13], 2),
                'small' => round($bet_totals[14], 2)
            ],
            'matrix' => array_values($matrix),
            'recent_bets' => $recent_bets
        ]);
        exit;
    }

    echo json_encode(['success' => false, 'error' => 'Unknown action']);
} catch (\Exception $e) {
    error_log("Error in api/game-controller.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Server error occurred: ' . $e->getMessage()]);
}
