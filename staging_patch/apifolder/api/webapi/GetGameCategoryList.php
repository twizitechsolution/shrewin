<?php
	include "../../conn.php";
			
	header('Content-Type: application/json; charset=utf-8');
	header('Strict-Transport-Security: max-age=31536000');
	header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
	header('Access-Control-Allow-Credentials: true');
	$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
	header('Access-Control-Allow-Origin: ' . $origin);
	
	date_default_timezone_set("Asia/Kolkata");
	$shnunc = date("Y-m-d H:i:s");
	
	$jsonRaw = '[
  {
    "id": 2,
    "typeNameCode": 9302,
    "categoryCode": "Popular",
    "categoryName": "Popular",
    "state": 1,
    "sort": 188,
    "categoryImg": "/assets/gamecategory/popular.svg"
  },
  {
    "id": 1,
    "typeNameCode": 9301,
    "categoryCode": "Lottery",
    "categoryName": "Lottery",
    "state": 1,
    "sort": 168,
    "categoryImg": "/assets/gamecategory/lottery.svg"
  },
  {
    "id": 8,
    "typeNameCode": 9308,
    "categoryCode": "Flash",
    "categoryName": "Flash",
    "state": 1,
    "sort": 148,
    "categoryImg": "/assets/gamecategory/flash.svg"
  },
  {
    "id": 4,
    "typeNameCode": 9304,
    "categoryCode": "Slot",
    "categoryName": "Slot",
    "state": 1,
    "sort": 138,
    "categoryImg": "/assets/gamecategory/slot.svg"
  },
  {
    "id": 3,
    "typeNameCode": 9303,
    "categoryCode": "Fish",
    "categoryName": "Fishing",
    "state": 1,
    "sort": 128,
    "categoryImg": "/assets/gamecategory/fish.svg"
  },
  {
    "id": 9,
    "typeNameCode": 9309,
    "categoryCode": "BigAward",
    "categoryName": "Super Jackpot",
    "state": 1,
    "sort": 98,
    "categoryImg": "/assets/gamecategory/bigaward.svg"
  },
  {
    "id": 5,
    "typeNameCode": 9305,
    "categoryCode": "Sport",
    "categoryName": "Sport",
    "state": 1,
    "sort": 5,
    "categoryImg": "/assets/gamecategory/sport.svg"
  },
  {
    "id": 6,
    "typeNameCode": 9306,
    "categoryCode": "Video",
    "categoryName": "Live Casino",
    "state": 1,
    "sort": 4,
    "categoryImg": "/assets/gamecategory/video.svg"
  },
  {
    "id": 7,
    "typeNameCode": 9307,
    "categoryCode": "Chess",
    "categoryName": "Chess / Rummy",
    "state": 1,
    "sort": 3,
    "categoryImg": "/assets/gamecategory/chess.svg"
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
	echo json_encode($res, JSON_UNESCAPED_SLASHES);
?>