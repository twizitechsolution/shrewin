<?php
require_once __DIR__ . "/_common.php";

$pageNo = max(1, intval($_GET['pageNo'] ?? 1));
$pageSize = max(1, min(50, intval($_GET['pageSize'] ?? 10)));
$offset = ($pageNo - 1) * $pageSize;

$list = [];
$res = $conn->query("SELECT kalaparichaya, phalitansa FROM gellaluhogiondu_phalitansa_moto ORDER BY shonu DESC LIMIT $pageSize OFFSET $offset");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $list[] = [
            'issueNumber' => $row['kalaparichaya'],
            'premium' => $row['phalitansa'],
        ];
    }
}

$cntRow = $conn->query("SELECT COUNT(*) AS cnt FROM gellaluhogiondu_phalitansa_moto")->fetch_assoc();
$totalCount = intval($cntRow['cnt'] ?? 0);
$totalPage = max(1, (int)ceil($totalCount / $pageSize));

// Compute frequency statistics for bikes 1..10 across top 3 positions
$stats = [];
for ($b = 1; $b <= 10; $b++) {
    $stats[(string)$b] = [0, 0, 0];
}
$statRes = $conn->query("SELECT phalitansa FROM gellaluhogiondu_phalitansa_moto ORDER BY shonu DESC LIMIT 100");
if ($statRes) {
    while ($sr = $statRes->fetch_assoc()) {
        $parts = explode(',', $sr['phalitansa']);
        for ($p = 0; $p < 3; $p++) {
            if (isset($parts[$p])) {
                $bk = (string)intval($parts[$p]);
                if (isset($stats[$bk])) {
                    $stats[$bk][$p]++;
                }
            }
        }
    }
}

echo json_encode([
    'data' => [
        'list' => $list,
        'statistics' => $stats,
        'pageNo' => $pageNo,
        'totalPage' => $totalPage,
        'totalCount' => $totalCount,
    ],
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceTime' => lotteryServiceTimeMs(),
], JSON_UNESCAPED_SLASHES);
