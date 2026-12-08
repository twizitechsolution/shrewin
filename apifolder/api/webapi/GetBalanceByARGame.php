<?php 
	include "../../conn.php";
	include "../../functions2.php";
	
	header('Content-Type: application/json; charset=utf-8');
	header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
	header('Access-Control-Allow-Credentials: true');
	$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
	header('Access-Control-Allow-Origin: ' . $origin);
	
	date_default_timezone_set("Asia/Kolkata");
	$shnunc = date("Y-m-d H:i:s");

	
	$amount = 0;
	if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
		$bearer = explode(" ", $_SERVER['HTTP_AUTHORIZATION']);
		$author = isset($bearer[1]) ? $bearer[1] : '';
		if (!empty($author)) {
			$is_jwt_valid = is_jwt_valid($author);
			$data_auth = json_decode($is_jwt_valid, 1);
			if(isset($data_auth['status']) && $data_auth['status'] === 'Success') {
				$userId = intval($data_auth['payload']['id']);
				$balquery = "SELECT motta FROM shonu_kaichila WHERE balakedara = $userId";
				$balresult = $conn->query($balquery);
				if ($balresult && $row = mysqli_fetch_array($balresult)) {
					$amount = floatval($row['motta']);
				}
			}
		}
	}
	$res = [
		'data' => [
			'amount' => $amount,
			'gameBalance' => 0.00
		],
		'code' => 0,
		'msg' => 'Succeed',
		'msgCode' => 0,
		'serviceNowTime' => $shnunc
	];


	echo json_encode($res, JSON_UNESCAPED_SLASHES);
?>