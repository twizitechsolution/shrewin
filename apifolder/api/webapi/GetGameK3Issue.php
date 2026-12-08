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
	$shonubody = file_get_contents("php://input");
	$shonupost = json_decode($shonubody, true);
	if (!$shonupost) {
		$shonupost = $_POST;
	}

	$typeId = isset($shonupost['typeId']) ? intval($shonupost['typeId']) : (isset($shonupost['typeid']) ? intval($shonupost['typeid']) : 9);
	if ($typeId == 1) $typeId = 9;
	if ($typeId == 2) $typeId = 10;
	if ($typeId == 3) $typeId = 11;
	if ($typeId == 4) $typeId = 12;
	if ($typeId < 9 || $typeId > 12) $typeId = 9;

	$oedajnahb = 'gelluonduhogu_kemuru';
	$intervalM = 1;
	$addMinutes = '+1 minute';

	if ($typeId == 10) {
		$oedajnahb = 'gelluonduhogu_kemuru_drei';
		$intervalM = 3;
		$addMinutes = '+3 minute';
	} else if ($typeId == 11) {
		$oedajnahb = 'gelluonduhogu_kemuru_funf';
		$intervalM = 5;
		$addMinutes = '+5 minute';
	} else if ($typeId == 12) {
		$oedajnahb = 'gelluonduhogu_kemuru_zehn';
		$intervalM = 10;
		$addMinutes = '+10 minute';
	}

	$samasye = "SELECT atadaaidi, dinankavannuracisi FROM $oedajnahb ORDER BY kramasankhye DESC LIMIT 1";
	$samasyephalitansa = $conn->query($samasye);
	$samasyesreni = $samasyephalitansa ? mysqli_fetch_array($samasyephalitansa) : null;

	$data = [];
	if ($samasyesreni) {
		$data['issueNumber'] = $samasyesreni['atadaaidi'];
		$data['startTime'] = $samasyesreni['dinankavannuracisi'];
		$ondusamaya = strtotime($addMinutes, strtotime($samasyesreni['dinankavannuracisi']));
		$data['endTime'] = date('Y-m-d H:i:s', $ondusamaya);
		$data['serviceTime'] = date('Y-m-d H:i:s');
		$data['intervalM'] = $intervalM;
	} else {
		$data['issueNumber'] = date('YmdHi') . '1000' . $typeId;
		$data['startTime'] = date('Y-m-d H:i:s');
		$data['endTime'] = date('Y-m-d H:i:s', strtotime($addMinutes));
		$data['serviceTime'] = date('Y-m-d H:i:s');
		$data['intervalM'] = $intervalM;
	}

	$res['data'] = $data;
	$res['code'] = 0;
	$res['msg'] = 'Succeed';
	$res['msgCode'] = 0;
	http_response_code(200);
	echo json_encode($res);
?>