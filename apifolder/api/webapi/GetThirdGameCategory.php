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
[{"slotsTypeID":18,"slotsName":"JILI","vendorId":18,"vendorCode":"JILI","state":1,"vendorImg":"/ossimg/shreewin/vendorlogo/vendorlogo_20260824190502s1ey.png","isMaintain":0,"isGameSaasMaintain":0},{"slotsTypeID":45,"slotsName":"INOUT","vendorId":45,"vendorCode":"INOUT","state":1,"vendorImg":"/ossimg/shreewin/vendorlogo/vendorlogo_20260824190916fd91.png","isMaintain":0,"isGameSaasMaintain":0},{"slotsTypeID":5,"slotsName":"PG","vendorId":5,"vendorCode":"PG","state":1,"vendorImg":"/ossimg/shreewin/vendorlogo/vendorlogo_20260824190252kyb2.png","isMaintain":0,"isGameSaasMaintain":0},{"slotsTypeID":4,"slotsName":"MG","vendorId":4,"vendorCode":"MG","state":1,"vendorImg":"/ossimg/shreewin/vendorlogo/vendorlogo_20260824190242ff1u.png","isMaintain":0,"isGameSaasMaintain":0},{"slotsTypeID":2,"slotsName":"CQ9","vendorId":2,"vendorCode":"CQ9","state":1,"vendorImg":"/ossimg/shreewin/vendorlogo/vendorlogo_20260824190130yus1.png","isMaintain":0,"isGameSaasMaintain":0},{"slotsTypeID":6,"slotsName":"JDB","vendorId":6,"vendorCode":"JDB","state":1,"vendorImg":"/ossimg/shreewin/vendorlogo/vendorlogo_20260824190301m4bx.png","isMaintain":0,"isGameSaasMaintain":0},{"slotsTypeID":12,"slotsName":"AG_Electronic","vendorId":12,"vendorCode":"AG_Electronic","state":1,"vendorImg":"/ossimg/shreewin/vendorlogo/vendorlogo_202608241903592jbw.png","isMaintain":0,"isGameSaasMaintain":0},{"slotsTypeID":41,"slotsName":"G9","vendorId":41,"vendorCode":"G9","state":1,"vendorImg":"/ossimg/shreewin/vendorlogo/vendorlogo_20260824190855duje.png","isMaintain":0,"isGameSaasMaintain":0},{"slotsTypeID":47,"slotsName":"TURBO","vendorId":47,"vendorCode":"TURBO","state":1,"vendorImg":"/ossimg/shreewin/vendorlogo/vendorlogo_20260824190943gr6s.png","isMaintain":0,"isGameSaasMaintain":0},{"slotsTypeID":49,"slotsName":"NG","vendorId":49,"vendorCode":"NG","state":1,"vendorImg":"/ossimg/shreewin/vendorlogo/vendorlogo_20260824190957yu4t.png","isMaintain":0,"isGameSaasMaintain":0},{"slotsTypeID":46,"slotsName":"BGAMING","vendorId":46,"vendorCode":"BGAMING","state":1,"vendorImg":"/ossimg/shreewin/vendorlogo/vendorlogo_20260824190929971q.png","isMaintain":0,"isGameSaasMaintain":0}]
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