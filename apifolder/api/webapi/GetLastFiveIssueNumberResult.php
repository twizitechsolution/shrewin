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

	$jayshriram = 'gellaluhogiondu_phalitansa';
	if ($typeId == 2) {
		$jayshriram = 'gellaluhogiondu_phalitansa_drei';
	} else if ($typeId == 3) {
		$jayshriram = 'gellaluhogiondu_phalitansa_funf';
	} else if ($typeId == 4 || $typeId == 5) {
		$jayshriram = 'gellaluhogiondu_phalitansa_zehn';
	}

	$samasye = "SELECT phalitansa FROM $jayshriram ORDER BY shonu DESC LIMIT 5";
	$samasyephalitansa = $conn->query($samasye);
	$data = array();
	if ($samasyephalitansa && $samasyephalitansa->num_rows > 0) {
		$numbers = [];
		while ($row = $samasyephalitansa->fetch_assoc()) {
			$numbers[] = $row['phalitansa'];
		}
		$data['number'] = implode(',', $numbers);
	} else {
		$data['number'] = "1,3,5,7,9";
	}

	$res['data'] = $data;
	$res['code'] = 0;
	$res['msg'] = 'Succeed';
	$res['msgCode'] = 0;
	http_response_code(200);
	echo json_encode($res);
?>