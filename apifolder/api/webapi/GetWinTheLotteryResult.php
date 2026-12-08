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

	$issueNumbers = [];
	if (isset($shonupost['issueNumber'])) {
		if (is_array($shonupost['issueNumber'])) {
			$issueNumbers = $shonupost['issueNumber'];
		} else {
			$issueNumbers = [$shonupost['issueNumber']];
		}
	}

	$bearer = isset($_SERVER['HTTP_AUTHORIZATION']) ? explode(" ", $_SERVER['HTTP_AUTHORIZATION']) : [];
	$author = isset($bearer[1]) ? $bearer[1] : (isset($bearer[0]) ? $bearer[0] : '');
	$userId = 0;
	if (!empty($author)) {
		$is_jwt_valid = is_jwt_valid($author);
		$data_auth = json_decode($is_jwt_valid, 1);
		if (isset($data_auth['status']) && $data_auth['status'] === 'Success' && isset($data_auth['payload']['id'])) {
			$userId = intval($data_auth['payload']['id']);
		}
	}

	$data = [];
	if (empty($issueNumbers)) {
		// Get latest 1 result
		$qLatest = $conn->query("SELECT kalaparichaya, phalitansa FROM gellaluhogiondu_phalitansa ORDER BY shonu DESC LIMIT 1");
		if ($qLatest && $rLatest = $qLatest->fetch_assoc()) {
			$issueNumbers = [$rLatest['kalaparichaya']];
		}
	}

	foreach ($issueNumbers as $issueNumber) {
		$issueNumber = mysqli_real_escape_string($conn, strval($issueNumber));
		if (empty($issueNumber)) continue;

		$typeChar = strlen($issueNumber) >= 13 ? $issueNumber[12] : '1';
		$jayshriram = 'bajikattuttate';
		$phalitansaTable = 'gellaluhogiondu_phalitansa';

		if ($typeChar == '2') {
			$jayshriram = 'bajikattuttate_drei';
			$phalitansaTable = 'gellaluhogiondu_phalitansa_drei';
		} else if ($typeChar == '3') {
			$jayshriram = 'bajikattuttate_funf';
			$phalitansaTable = 'gellaluhogiondu_phalitansa_funf';
		} else if ($typeChar == '4' || $typeChar == '5') {
			$jayshriram = 'bajikattuttate_zehn';
			$phalitansaTable = 'gellaluhogiondu_phalitansa_zehn';
		}

		// Find actual drawn result
		$drawNum = null;
		$qDraw = $conn->query("SELECT phalitansa FROM $phalitansaTable WHERE kalaparichaya = '$issueNumber' LIMIT 1");
		if ($qDraw && $rDraw = $qDraw->fetch_assoc()) {
			$drawNum = intval($rDraw['phalitansa']);
		}

		// Check user bet if logged in
		$userBet = null;
		if ($userId > 0) {
			$samasye = "SELECT phalaphala, sesabida, ergebnis FROM $jayshriram WHERE kalaparichaya = '$issueNumber' AND byabaharkarta = $userId ORDER BY parichaya DESC LIMIT 1";
			$samasyephalitansa = $conn->query($samasye);
			if ($samasyephalitansa && $samasyephalitansa->num_rows > 0) {
				$userBet = $samasyephalitansa->fetch_assoc();
			}
		}

		$item = [];
		$item['issueNumber'] = $issueNumber;
		$finalNum = $userBet && isset($userBet['ergebnis']) ? intval($userBet['ergebnis']) : ($drawNum !== null ? $drawNum : 0);
		$item['number'] = $finalNum;

		// Color mapping
		if ($finalNum == 0) {
			$color = 'red,violet';
		} else if ($finalNum == 5) {
			$color = 'green,violet';
		} else if (in_array($finalNum, [1, 3, 7, 9])) {
			$color = 'green';
		} else {
			$color = 'red';
		}
		$item['colour'] = $color;
		$item['typeName'] = $typeChar;

		if ($userBet) {
			$item['winAmount'] = floatval($userBet['sesabida']);
			if ($userBet['phalaphala'] === 'gagner') {
				$item['state'] = 1;
			} else if ($userBet['phalaphala'] === 'perte') {
				$item['state'] = 0;
			} else {
				$item['state'] = 2;
			}
		} else {
			$item['winAmount'] = 0;
			$item['state'] = 2; // No bet placed for this user
		}

		$data[] = $item;
	}

	$res['data'] = $data;
	$res['code'] = 0;
	$res['msg'] = 'Succeed';
	$res['msgCode'] = 0;
	http_response_code(200);
	echo json_encode($res);
?>