<?php
	include "../../conn.php";
			
	header('Content-Type: application/json; charset=utf-8');
	header('Strict-Transport-Security: max-age=31536000');
	header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
	header('Access-Control-Allow-Credentials: true');
	$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
	header('Access-Control-Allow-Origin: ' . $origin);
	header('vary: Origin');
	
	date_default_timezone_set("Asia/Kolkata");
	$shnunc = date("Y-m-d H:i:s");
	
	$jsonRaw = '[
  {
    "id": 1,
    "typeNameCode": 9301,
    "categoryCode": "Lottery",
    "categoryName": "Lottery",
    "state": 1,
    "sort": 100,
    "categoryImg": "/images/gamecategory/gamecategory_20240620140153mtqe.png"
  },
  {
    "id": 8,
    "typeNameCode": 9308,
    "categoryCode": "Flash",
    "categoryName": "Flash",
    "state": 1,
    "sort": 90,
    "categoryImg": "/images/gamecategory/gamecategory_202406201400361ydn.png"
  },
  {
    "id": 4,
    "typeNameCode": 9304,
    "categoryCode": "Slot",
    "categoryName": "Slot",
    "state": 1,
    "sort": 80,
    "categoryImg": "/images/gamecategory/gamecategory_20240620140203bwnl.png"
  },
  {
    "id": 3,
    "typeNameCode": 9303,
    "categoryCode": "Fish",
    "categoryName": "Fishing",
    "state": 1,
    "sort": 70,
    "categoryImg": "/images/gamecategory/gamecategory_2024062014004596yn.png"
  },
  {
    "id": 9,
    "typeNameCode": 9309,
    "categoryCode": "BigAward",
    "categoryName": "Super Jackpot",
    "state": 1,
    "sort": 60,
    "categoryImg": "/images/gamecategory/gamecategory_20240620140139642m.png"
  },
  {
    "id": 2,
    "typeNameCode": 9302,
    "categoryCode": "Popular",
    "categoryName": "Popular",
    "state": 1,
    "sort": 50,
    "categoryImg": "/images/gamecategory/gamecategory_202406201400247n7o.png"
  },
  {
    "id": 5,
    "typeNameCode": 9305,
    "categoryCode": "Sport",
    "categoryName": "Sport",
    "state": 1,
    "sort": 40,
    "categoryImg": "/images/gamecategory/gamecategory_20240620140139642m.png"
  },
  {
    "id": 6,
    "typeNameCode": 9306,
    "categoryCode": "Video",
    "categoryName": "Live Casino",
    "state": 1,
    "sort": 30,
    "categoryImg": "/images/gamecategory/gamecategory_20240620140130i8ej.png"
  },
  {
    "id": 7,
    "typeNameCode": 9307,
    "categoryCode": "Chess",
    "categoryName": "Chess / Rummy",
    "state": 1,
    "sort": 20,
    "categoryImg": "/images/gamecategory/gamecategory_20240620140121tl1j.png"
  }
]';
	$data = json_decode($jsonRaw, true);
	
	$res = [
		'data' => $data,
		'code' => 0,
		'msg' => 'Succeed',
		'msgCode' => 0,
		'serviceNowTime' => $shnunc,
	];
	http_response_code(200);
	echo json_encode($res, JSON_UNESCAPED_SLASHES);
?>
