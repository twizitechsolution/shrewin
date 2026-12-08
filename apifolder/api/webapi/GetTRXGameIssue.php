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

	$typeId = isset($shonupost['typeId']) ? intval($shonupost['typeId']) : (isset($shonupost['typeid']) ? intval($shonupost['typeid']) : 13);
	if ($typeId == 1) $typeId = 13;
	if ($typeId == 2) $typeId = 14;
	if ($typeId == 3) $typeId = 15;
	if ($typeId == 4) $typeId = 16;
	if ($typeId < 13 || $typeId > 16) $typeId = 13;

	$tbl_issue = 'gelluonduhogu_trx';
	$tbl_res = 'gellaluhogiondu_trx';
	$intervalM = 1;
	$addMinutes = '+1 minute';

	if ($typeId == 14) {
		$tbl_issue = 'gelluonduhogu_trx3';
		$tbl_res = 'gellaluhogiondu_trx3';
		$intervalM = 3;
		$addMinutes = '+3 minute';
	} else if ($typeId == 15) {
		$tbl_issue = 'gelluonduhogu_trx5';
		$tbl_res = 'gellaluhogiondu_trx5';
		$intervalM = 5;
		$addMinutes = '+5 minute';
	} else if ($typeId == 16) {
		$tbl_issue = 'gelluonduhogu_trx10';
		$tbl_res = 'gellaluhogiondu_trx10';
		$intervalM = 10;
		$addMinutes = '+10 minute';
	}

	$samasye = "SELECT atadaaidi, dinankavannuracisi FROM $tbl_issue ORDER BY kramasankhye DESC LIMIT 1";
	$samasyephalitansa = $conn->query($samasye);
	$samasyesreni = $samasyephalitansa ? mysqli_fetch_array($samasyephalitansa) : null;

	$data = [];
	if ($samasyesreni) {
		$data['predraw']['issueNumber'] = $samasyesreni['atadaaidi'];
		$data['predraw']['startTime'] = $samasyesreni['dinankavannuracisi'];
		$ondusamaya = strtotime($addMinutes, strtotime($samasyesreni['dinankavannuracisi']));
		$data['predraw']['endTime'] = date('Y-m-d H:i:s', $ondusamaya);
		$data['predraw']['serviceTime'] = date('Y-m-d H:i:s');
		$data['predraw']['intervalM'] = $intervalM;
	} else {
		$data['predraw']['issueNumber'] = date('YmdHi') . '1000' . $typeId;
		$data['predraw']['startTime'] = date('Y-m-d H:i:s');
		$data['predraw']['endTime'] = date('Y-m-d H:i:s', strtotime($addMinutes));
		$data['predraw']['serviceTime'] = date('Y-m-d H:i:s');
		$data['predraw']['intervalM'] = $intervalM;
	}

	$sres = "SELECT kalaparichaya, bh, hash, dinankavannuracisi FROM $tbl_res ORDER BY shonu DESC LIMIT 1";
	$sres_res = $conn->query($sres);
	$sres_row = $sres_res ? mysqli_fetch_array($sres_res) : null;
	if ($sres_row) {
		$data['settled']['issueNumber'] = $sres_row['kalaparichaya'];
		$data['settled']['sumCount'] = null;
		$data['settled']['premium'] = 1;
		$data['settled']['blockID'] = $sres_row['hash'];
		$data['settled']['number'] = $sres_row['bh'];
	} else {
		$data['settled']['issueNumber'] = $data['predraw']['issueNumber'];
		$data['settled']['sumCount'] = null;
		$data['settled']['premium'] = 1;
		$data['settled']['blockID'] = '0x' . substr(md5(time()), 0, 16);
		$data['settled']['number'] = '5';
	}

	$res['data'] = $data;
	$res['code'] = 0;
	$res['msg'] = 'Succeed';
	$res['msgCode'] = 0;
	http_response_code(200);
	echo json_encode($res);
?>