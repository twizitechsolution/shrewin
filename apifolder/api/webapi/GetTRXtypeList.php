<?php 
	include "../../conn.php";
	include "../../functions2.php";
	
	header('Content-Type: application/json; charset=utf-8');
	header('Strict-Transport-Security: max-age=31536000');
	header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
	header('Access-Control-Allow-Credentials: true');
	$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
	header('Access-Control-Allow-Origin: ' . $origin);
	header('vary: Origin');
	
	date_default_timezone_set("Asia/Kolkata");
	$shnunc = date("Y-m-d H:i:s");
	$res = [
		'code' => 0,
		'msg' => 'Succeed',
		'msgCode' => 0,
		'serviceNowTime' => $shnunc,
	];

	$data = [
		[
			'typeID' => 13,
			'typeName' => 'Win 1 minute',
			'intervalM' => 1,
			'scope' => '1|10|100|1000',
			'betMultiple' => '1|5|10|20|50|100',
			'sort' => 4
		],
		[
			'typeID' => 14,
			'typeName' => 'Win 3 minute',
			'intervalM' => 3,
			'scope' => '1|10|100|1000',
			'betMultiple' => '1|5|10|20|50|100',
			'sort' => 3
		],
		[
			'typeID' => 15,
			'typeName' => 'Win 5 minute',
			'intervalM' => 5,
			'scope' => '1|10|100|1000',
			'betMultiple' => '1|5|10|20|50|100',
			'sort' => 2
		],
		[
			'typeID' => 16,
			'typeName' => 'Win 10 minute',
			'intervalM' => 10,
			'scope' => '1|10|100|1000',
			'betMultiple' => '1|5|10|20|50|100',
			'sort' => 1
		]
	];

	$res['data'] = $data;
	$res['code'] = 0;
	$res['msg'] = 'Succeed';
	$res['msgCode'] = 0;
	http_response_code(200);
	echo json_encode($res);
?>