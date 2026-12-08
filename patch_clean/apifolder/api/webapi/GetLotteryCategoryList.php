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
    "categoryCode": "Win Go",
    "categoryName": "Win Go",
    "state": 1,
    "sort": 55,
    "categoryImg": "/assets/lotterycategory_20240620152028vsnk.png",
    "wingoAmount": null,
    "k3Amount": null,
    "fiveDAmount": null,
    "trxWingoAmount": null
  },
  {
    "id": 4,
    "categoryCode": "Trx Win Go",
    "categoryName": "Trx Win Go",
    "state": 1,
    "sort": 22,
    "categoryImg": "/assets/lotterycategory_20240620150221yb9i.png",
    "wingoAmount": null,
    "k3Amount": null,
    "fiveDAmount": null,
    "trxWingoAmount": null
  },
  {
    "id": 3,
    "categoryCode": "5D",
    "categoryName": "5D",
    "state": 1,
    "sort": 33,
    "categoryImg": "/assets/lotterycategory_20240620150211c7oa.png",
    "wingoAmount": null,
    "k3Amount": null,
    "fiveDAmount": null,
    "trxWingoAmount": null
  },
  {
    "id": 2,
    "categoryCode": "K3",
    "categoryName": "K3",
    "state": 1,
    "sort": 44,
    "categoryImg": "/assets/lotterycategory_20240620150203d11g.png",
    "wingoAmount": null,
    "k3Amount": null,
    "fiveDAmount": null,
    "trxWingoAmount": null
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
