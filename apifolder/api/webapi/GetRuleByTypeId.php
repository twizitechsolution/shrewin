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

	$typeId = isset($shonupost['typeId']) ? intval($shonupost['typeId']) : (isset($shonupost['typeid']) ? intval($shonupost['typeid']) : 1);
	if ($typeId <= 0) $typeId = 1;

	$ruleDesc = '<p>1 minute 1 issue, 45 seconds to order, 15 seconds waiting for draw.</p><p>Select green: if 1,3,7,9 you win 2x. If 5, you win 1.5x.</p><p>Select red: if 2,4,6,8 you win 2x. If 0, you win 1.5x.</p><p>Select violet: if 0 or 5 you win 4.5x.</p><p>Select number: win 9x.</p><p>Select Big/Small: win 2x.</p>';

	$data['typeID'] = $typeId;
	$data['gamePresentation'] = $ruleDesc;
	
	$res['data'] = $data;
	$res['code'] = 0;
	$res['msg'] = 'Succeed';
	$res['msgCode'] = 0;
	http_response_code(200);
	echo json_encode($res);
?>