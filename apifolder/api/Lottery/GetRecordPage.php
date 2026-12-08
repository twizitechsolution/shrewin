<?php
require_once __DIR__ . "/_common.php";
$uid = lotteryGetAuthUid();
$pageNo = max(1, intval($_GET['pageNo'] ?? 1));
$pageSize = max(1, min(50, intval($_GET['pageSize'] ?? 10)));
$offset = ($pageNo - 1) * $pageSize;

$list = [];
$totalCount = 0;

if ($uid > 0) {
    $sql = "SELECT b.*, r.phalitansa AS settled_result
            FROM bajikattuttate_moto b
            LEFT JOIN gellaluhogiondu_phalitansa_moto r ON b.kalaparichaya = r.kalaparichaya
            WHERE b.byabaharkarta = $uid
            ORDER BY b.parichaya DESC
            LIMIT $pageSize OFFSET $offset";
    $res = $conn->query($sql);
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $state = 2; // pending
            if ($row['phalaphala'] === 'gellu') $state = 1;
            elseif ($row['phalaphala'] === 'solu') $state = 0;

            $betAmt = floatval($row['ketebida']);
            $realAmt = floatval($row['sesabida']);
            $fee = round($betAmt - $realAmt, 2);
            $payout = floatval($row['zufallig']);
            $winLose = ($state === 1) ? round($payout - $betAmt, 2) : (($state === 0) ? -$betAmt : 0.00);

            $list[] = [
                'orderNumber' => $row['order_no'],
                'issueNumber' => $row['kalaparichaya'],
                'betContent' => $row['prakar'] . '_' . $row['ojana'],
                'state' => $state,
                'winLoseAmount' => $winLose,
                'betAmount' => $betAmt,
                'realAmount' => $realAmt,
                'serviceCharge' => $fee,
                'amount' => intval($row['menge']),
                'betCount' => intval($row['wettanzahl']),
                'betTime' => strtotime($row['tiarikala']) * 1000,
                'premium' => $row['settled_result'] ?: ($row['ergebnis'] ?: ''),
            ];
        }
    }
    $cntRow = $conn->query("SELECT COUNT(*) AS cnt FROM bajikattuttate_moto WHERE byabaharkarta = $uid")->fetch_assoc();
    $totalCount = intval($cntRow['cnt'] ?? 0);
}

$totalPage = $totalCount > 0 ? (int)ceil($totalCount / $pageSize) : 0;
echo json_encode([
    'data' => [
        'list' => $list,
        'pageNo' => $pageNo,
        'totalPage' => $totalPage,
        'totalCount' => $totalCount,
    ],
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceTime' => lotteryServiceTimeMs(),
], JSON_UNESCAPED_SLASHES);
