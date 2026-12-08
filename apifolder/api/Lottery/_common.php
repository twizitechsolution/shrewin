<?php
include_once __DIR__ . "/../../conn.php";
include_once __DIR__ . "/../../functions2.php";
header('Content-Type: application/json; charset=utf-8');
$origin = $_SERVER['HTTP_ORIGIN'] ?? '*';
header('Access-Control-Allow-Origin: ' . $origin);
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
header('Access-Control-Allow-Credentials: true');
date_default_timezone_set("Asia/Kolkata");

function lotteryGetAuthUid() {
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    $bearer = explode(" ", $authHeader);
    $token = $bearer[1] ?? ($bearer[0] ?? '');
    if (empty($token) && isset($_GET['Token'])) {
        $token = $_GET['Token'];
    }
    if (empty($token)) return 0;
    $decoded = json_decode(is_jwt_valid($token), true);
    if (($decoded['status'] ?? '') === 'Success' && isset($decoded['payload']['id'])) {
        return intval($decoded['payload']['id']);
    }
    return 0;
}

function lotteryServiceTimeMs() {
    return (int)round(microtime(true) * 1000);
}
