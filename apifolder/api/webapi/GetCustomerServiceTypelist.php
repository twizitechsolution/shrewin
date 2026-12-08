<?php
include "../../conn.php";
header('Content-Type: application/json; charset=utf-8');
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '*';
header('Access-Control-Allow-Origin: ' . $origin);
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
header('Access-Control-Allow-Credentials: true');
date_default_timezone_set('Asia/Kolkata');
$shnunc = date('Y-m-d H:i:s');
$dataJson = <<<'JSON'
[]
JSON;
$data = json_decode($dataJson, true);
echo json_encode([
    'data' => $data,
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'traceId' => '',
    'serviceNowTime' => $shnunc,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);