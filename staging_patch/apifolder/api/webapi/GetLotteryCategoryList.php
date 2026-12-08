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
    "id": 1,
    "categoryCode": "Win Go",
    "categoryName": "Win Go",
    "state": 1,
    "sort": 0,
    "categoryImg": "/assets/lotterycategory/wingo.png",
    "wingoAmount": null,
    "k3Amount": null,
    "fiveDAmount": null,
    "trxWingoAmount": null,
    "motoRaceAmount": null,
    "videoWinGoAmount": null,
    "gameCode": "WinGo_30S"
  },
  {
    "id": 2,
    "categoryCode": "K3",
    "categoryName": "K3",
    "state": 1,
    "sort": 0,
    "categoryImg": "/assets/lotterycategory/k3.png",
    "wingoAmount": null,
    "k3Amount": null,
    "fiveDAmount": null,
    "trxWingoAmount": null,
    "motoRaceAmount": null,
    "videoWinGoAmount": null,
    "gameCode": "K3_1M"
  },
  {
    "id": 3,
    "categoryCode": "5D",
    "categoryName": "5D",
    "state": 1,
    "sort": 0,
    "categoryImg": "/assets/lotterycategory/5d.png",
    "wingoAmount": null,
    "k3Amount": null,
    "fiveDAmount": null,
    "trxWingoAmount": null,
    "motoRaceAmount": null,
    "videoWinGoAmount": null,
    "gameCode": "D5_1M"
  },
  {
    "id": 4,
    "categoryCode": "Trx Win Go",
    "categoryName": "Trx Win Go",
    "state": 1,
    "sort": 0,
    "categoryImg": "/assets/lotterycategory/trx.png",
    "wingoAmount": null,
    "k3Amount": null,
    "fiveDAmount": null,
    "trxWingoAmount": null,
    "motoRaceAmount": null,
    "videoWinGoAmount": null,
    "gameCode": "TrxWinGo_1M"
  },
  {
    "id": 9,
    "categoryCode": "MotoRace",
    "categoryName": "MotoRace",
    "state": 1,
    "sort": 0,
    "categoryImg": "/assets/lotterycategory/motorace.png",
    "wingoAmount": null,
    "k3Amount": null,
    "fiveDAmount": null,
    "trxWingoAmount": null,
    "motoRaceAmount": null,
    "videoWinGoAmount": null,
    "gameCode": "MotoRace_1M"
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