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

	$bearer = isset($_SERVER['HTTP_AUTHORIZATION']) ? explode(" ", $_SERVER['HTTP_AUTHORIZATION']) : [];
	$author = isset($bearer[1]) ? $bearer[1] : (isset($bearer[0]) ? $bearer[0] : '');
	$amount = "0.00";

	if (!empty($author)) {
		$is_jwt_valid = is_jwt_valid($author);
		$data_auth = json_decode($is_jwt_valid, 1);
		$shonuid = 0;
		if (isset($data_auth['status']) && $data_auth['status'] === 'Success' && isset($data_auth['payload']['id'])) {
			$shonuid = intval($data_auth['payload']['id']);
		} else {
			$sesquery = "SELECT id FROM shonu_subjects WHERE akshinak = '".mysqli_real_escape_string($conn, $author)."' LIMIT 1";
			$sesresult = $conn->query($sesquery);
			if ($sesresult && $sesrow = $sesresult->fetch_assoc()) {
				$shonuid = intval($sesrow['id']);
			}
		}

		if ($shonuid > 0) {
			$balquery = "SELECT motta FROM shonu_kaichila WHERE balakedara = $shonuid LIMIT 1";
			$balresult = $conn->query($balquery);
			if ($balresult && $balarr = mysqli_fetch_array($balresult)) {
				$amount = sprintf("%.2f", floatval($balarr['motta']));
			}
		}
	}

	$res['data'] = ['amount' => $amount];
	$res['code'] = 0;
	$res['msg'] = 'Succeed';
	$res['msgCode'] = 0;
	http_response_code(200);
	echo json_encode($res);
?>