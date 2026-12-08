<?php
include_once(__DIR__ . "/serive/samparka.php");
date_default_timezone_set("Asia/Kolkata");

$currentDate = date('Ymd');
$nowTs = time();
$minuteStartTs = $nowTs - ($nowTs % 60);
$minuteStartStr = date('Y-m-d H:i:s', $minuteStartTs);
$seq = intval(($minuteStartTs - strtotime(date('Y-m-d 00:00:00'))) / 60) + 1;
$currentIssue = $currentDate . "10501" . str_pad((string)$seq, 4, '0', STR_PAD_LEFT);

// Seed 20 initial history draws if empty
$cntRes = $conn->query("SELECT COUNT(*) AS cnt FROM gellaluhogiondu_phalitansa_moto")->fetch_assoc();
if (intval($cntRes['cnt'] ?? 0) === 0) {
    for ($i = 20; $i >= 1; $i--) {
        $pastTs = $minuteStartTs - ($i * 60);
        $pastDate = date('Ymd', $pastTs);
        $pastSeq = intval(($pastTs - strtotime(date('Y-m-d 00:00:00', $pastTs))) / 60) + 1;
        if ($pastSeq < 1) $pastSeq = 1440 + $pastSeq;
        $pastIssue = $pastDate . "10501" . str_pad((string)$pastSeq, 4, '0', STR_PAD_LEFT);
        $bikes = range(1, 10);
        shuffle($bikes);
        $perm = implode(',', $bikes);
        $pastTimeStr = date('Y-m-d H:i:s', $pastTs);
        $conn->query("INSERT IGNORE INTO gellaluhogiondu_phalitansa_moto (kalaparichaya, phalitansa, dinankavannuracisi) VALUES ('$pastIssue', '$perm', '$pastTimeStr')");
    }
}

// Settle any previous unsettled issues in gelluonduhogu_moto
$unsettled = $conn->query("
    SELECT g.atadaaidi, g.dinankavannuracisi
    FROM gelluonduhogu_moto g
    LEFT JOIN gellaluhogiondu_phalitansa_moto r ON g.atadaaidi = r.kalaparichaya
    WHERE r.shonu IS NULL AND g.atadaaidi <> '$currentIssue'
    ORDER BY g.kramasankhye ASC
");
if ($unsettled) {
    while ($row = $unsettled->fetch_assoc()) {
        $issue = mysqli_real_escape_string($conn, $row['atadaaidi']);
        $bikes = range(1, 10);
        shuffle($bikes);
        $perm = implode(',', $bikes);
        $settleTime = date('Y-m-d H:i:s');
        $conn->query("INSERT IGNORE INTO gellaluhogiondu_phalitansa_moto (kalaparichaya, phalitansa, dinankavannuracisi) VALUES ('$issue', '$perm', '$settleTime')");

        // Settle all pending bets for this issue
        $bets = $conn->query("SELECT * FROM bajikattuttate_moto WHERE kalaparichaya = '$issue' AND phalaphala = 'perte'");
        if ($bets) {
            while ($bet = $bets->fetch_assoc()) {
                $prakar = $bet['prakar'];
                $ojana = $bet['ojana'];
                $sesabida = floatval($bet['sesabida']);
                $uid = intval($bet['byabaharkarta']);
                $betId = intval($bet['parichaya']);

                $posIdx = 0;
                if (strpos($prakar, 'Second') === 0) $posIdx = 1;
                elseif (strpos($prakar, 'Third') === 0) $posIdx = 2;
                $bikeAtPos = intval($bikes[$posIdx]);

                $won = false;
                $mult = 0.0;
                if (substr($prakar, -3) === 'Num') {
                    if (intval($ojana) === $bikeAtPos) {
                        $won = true;
                        $mult = 9.80;
                    }
                } elseif (substr($prakar, -7) === 'OddEven') {
                    $isOdd = ($bikeAtPos % 2 === 1);
                    if (($ojana === 'Odd' && $isOdd) || ($ojana === 'Even' && !$isOdd)) {
                        $won = true;
                        $mult = 2.00;
                    }
                } elseif (substr($prakar, -8) === 'BigSmall') {
                    $isBig = ($bikeAtPos >= 6);
                    if (($ojana === 'Big' && $isBig) || ($ojana === 'Small' && !$isBig)) {
                        $won = true;
                        $mult = 2.00;
                    }
                }

                $payout = $won ? round($sesabida * $mult, 2) : 0.00;
                $statusStr = $won ? 'gellu' : 'solu';
                $conn->query("UPDATE bajikattuttate_moto SET phalaphala = '$statusStr', ergebnis = '$perm', zufallig = '$payout' WHERE parichaya = $betId");
                if ($won && $payout > 0) {
                    $conn->query("UPDATE shonu_kaichila SET motta = motta + $payout WHERE balakedara = $uid");
                }
            }
        }
    }
}

// Insert current issue if not present
$chk = $conn->query("SELECT kramasankhye FROM gelluonduhogu_moto WHERE atadaaidi = '$currentIssue' LIMIT 1");
if (!$chk || $chk->num_rows === 0) {
    $conn->query("INSERT INTO gelluonduhogu_moto (atadaaidi, dinankavannuracisi) VALUES ('$currentIssue', '$minuteStartStr')");
}
echo "MotoRace settled/updated: $currentIssue\n";
