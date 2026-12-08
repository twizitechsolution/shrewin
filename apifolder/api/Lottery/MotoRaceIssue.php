<?php
require_once __DIR__ . "/_common.php";

// Ensure current minute period is settled & inserted
$curMinStart = time() - (time() % 60);
$curMinStr = date('Y-m-d H:i:s', $curMinStart);
$latest = $conn->query("SELECT atadaaidi, dinankavannuracisi FROM gelluonduhogu_moto ORDER BY kramasankhye DESC LIMIT 1")->fetch_assoc();
if (!$latest || $latest['dinankavannuracisi'] !== $curMinStr) {
    ob_start();
    include __DIR__ . "/../../../niyamitakelasa_moto.php";
    ob_end_clean();
    $latest = $conn->query("SELECT atadaaidi, dinankavannuracisi FROM gelluonduhogu_moto ORDER BY kramasankhye DESC LIMIT 1")->fetch_assoc();
}

$curIssue = $latest ? $latest['atadaaidi'] : (date('Ymd') . "105010001");
$curStartTs = $latest ? strtotime($latest['dinankavannuracisi']) : $curMinStart;
$curEndTs = $curStartTs + 60;

$prevRow = $conn->query("SELECT atadaaidi, dinankavannuracisi FROM gelluonduhogu_moto WHERE atadaaidi <> '$curIssue' ORDER BY kramasankhye DESC LIMIT 1")->fetch_assoc();
$prevIssue = $prevRow ? $prevRow['atadaaidi'] : (string)(intval($curIssue) - 1);
$prevStartTs = $prevRow ? strtotime($prevRow['dinankavannuracisi']) : ($curStartTs - 60);
$prevEndTs = $prevStartTs + 60;

$nextIssue = (string)(intval($curIssue) + 1);
$nextStartTs = $curEndTs;
$nextEndTs = $nextStartTs + 60;

echo json_encode([
    'gameCode' => 'MotoRace_1M',
    'intervalMinute' => 1.00,
    'state' => 1,
    'previous' => [
        'issueNumber' => $prevIssue,
        'startTime' => $prevStartTs * 1000,
        'endTime' => $prevEndTs * 1000,
    ],
    'current' => [
        'issueNumber' => $curIssue,
        'startTime' => $curStartTs * 1000,
        'endTime' => $curEndTs * 1000,
    ],
    'next' => [
        'issueNumber' => $nextIssue,
        'startTime' => $nextStartTs * 1000,
        'endTime' => $nextEndTs * 1000,
    ],
], JSON_UNESCAPED_SLASHES);
