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
			'typeID' => 9,
			'typeName' => 'K3 1 Minute',
			'intervalM' => 1,
			'scope' => '5|10|100|1000',
			'betMultiple' => '1|5|10|20|50|100',
			'sort' => 1
		],
		[
			'typeID' => 10,
			'typeName' => 'K3 3 Minute',
			'intervalM' => 3,
			'scope' => '5|10|100|1000',
			'betMultiple' => '1|5|10|20|50|100',
			'sort' => 2
		],
		[
			'typeID' => 11,
			'typeName' => 'K3 5 Minute',
			'intervalM' => 5,
			'scope' => '5|10|100|1000',
			'betMultiple' => '1|5|10|20|50|100',
			'sort' => 3
		],
		[
			'typeID' => 12,
			'typeName' => 'K3 10 Minute',
			'intervalM' => 10,
			'scope' => '5|10|100|1000',
			'betMultiple' => '1|5|10|20|50|100',
			'sort' => 4
		]
	];

	$res['data'] = $data;
	$res['code'] = 0;
	$res['msg'] = 'Succeed';
	$res['msgCode'] = 0;
	http_response_code(200);
	echo json_encode($res);
?>