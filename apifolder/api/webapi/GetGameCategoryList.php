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
[{"id":1,"typeNameCode":9301,"categoryCode":"Lottery","categoryName":"彩票","state":1,"sort":100,"categoryImg":"/ossimg/shreewin/gamecategory/gamecategory_20260824155643vvrg.png"},{"id":2,"typeNameCode":9302,"categoryCode":"Popular","categoryName":"热门游戏","state":1,"sort":99,"categoryImg":"/ossimg/shreewin/gamecategory/gamecategory_20260824155609qfak.png"},{"id":8,"typeNameCode":9308,"categoryCode":"Flash","categoryName":"小游戏","state":1,"sort":98,"categoryImg":"/ossimg/shreewin/gamecategory/gamecategory_202608241555592pxr.png"},{"id":4,"typeNameCode":9304,"categoryCode":"Slot","categoryName":"电子游戏","state":1,"sort":80,"categoryImg":"/ossimg/shreewin/gamecategory/gamecategory_20260824154911b3gp.png"},{"id":3,"typeNameCode":9303,"categoryCode":"Fish","categoryName":"捕鱼游戏","state":1,"sort":70,"categoryImg":"/ossimg/shreewin/gamecategory/gamecategory_20260824154800njj8.png"},{"id":7,"typeNameCode":9307,"categoryCode":"Chess","categoryName":"棋牌游戏","state":1,"sort":60,"categoryImg":"/ossimg/shreewin/gamecategory/gamecategory_20260824155724ucd8.png"},{"id":6,"typeNameCode":9306,"categoryCode":"Video","categoryName":"视讯游戏","state":1,"sort":20,"categoryImg":"/ossimg/shreewin/gamecategory/gamecategory_20260824155739qi6n.png"},{"id":5,"typeNameCode":9305,"categoryCode":"Sport","categoryName":"体育游戏","state":1,"sort":5,"categoryImg":"/ossimg/shreewin/gamecategory/gamecategory_20260824155548flmy.png"}]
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