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
		'code' => 11,
		'msg' => 'Method not allowed',
		'msgCode' => 12,
		'serviceNowTime' => $shnunc,
	];
	$shonubody = file_get_contents("php://input");
	$shonupost = json_decode($shonubody, true);
	if (!$shonupost) {
		$shonupost = $_POST;
	}
	
	if ($_SERVER['REQUEST_METHOD'] != 'GET') {
		$amount = isset($shonupost['amount']) ? floatval($shonupost['amount']) : 0;
		$betCount = isset($shonupost['betCount']) ? intval($shonupost['betCount']) : 1;
		$gameType = isset($shonupost['gameType']) ? htmlspecialchars(mysqli_real_escape_string($conn, strval($shonupost['gameType']))) : '1';
		$selectType = isset($shonupost['selectType']) ? htmlspecialchars(mysqli_real_escape_string($conn, strval($shonupost['selectType']))) : '0';
		$typeId = isset($shonupost['typeId']) ? intval($shonupost['typeId']) : (isset($shonupost['typeid']) ? intval($shonupost['typeid']) : 5);
		$issuenumber = isset($shonupost['issuenumber']) ? mysqli_real_escape_string($conn, strval($shonupost['issuenumber'])) : (isset($shonupost['issueNumber']) ? mysqli_real_escape_string($conn, strval($shonupost['issueNumber'])) : '');

		$bearer = isset($_SERVER['HTTP_AUTHORIZATION']) ? explode(" ", $_SERVER['HTTP_AUTHORIZATION']) : [];
		$author = isset($bearer[1]) ? $bearer[1] : (isset($bearer[0]) ? $bearer[0] : '');				
		
		$shonuid = 0;
		if (!empty($author)) {
			$is_jwt_valid = is_jwt_valid($author);
			$data_auth = json_decode($is_jwt_valid, 1);
			if (isset($data_auth['status']) && $data_auth['status'] === 'Success' && isset($data_auth['payload']['id'])) {
				$shonuid = intval($data_auth['payload']['id']);
			} else {
				$sesquery = "SELECT id FROM shonu_subjects WHERE akshinak = '".mysqli_real_escape_string($conn, $author)."' LIMIT 1";
				$sesresult = $conn->query($sesquery);
				if ($sesresult && $sesrow = $sesresult->fetch_assoc()) {
					$shonuid = intval($sesrow['id']);
				}
			}
		}

		if ($shonuid <= 0) {
			$res['code'] = 10;
			$res['msg'] = 'Login has expired';
			$res['msgCode'] = 10;
			http_response_code(200);
			echo json_encode($res);
			exit();
		}

		if ($typeId == 1) $typeId = 5;
		if ($typeId == 2) $typeId = 6;
		if ($typeId == 3) $typeId = 7;
		if ($typeId == 4) $typeId = 8;

		$oedajnahb = 'bajikattuttate_aidudi';
		$mothermary = 'gelluonduhogu_aidudi';
		if($typeId == 6){
			$oedajnahb = 'bajikattuttate_aidudi_drei';
			$mothermary = 'gelluonduhogu_aidudi_drei';
		}
		else if($typeId == 7){
			$oedajnahb = 'bajikattuttate_aidudi_funf';
			$mothermary = 'gelluonduhogu_aidudi_funf';
		}
		else if($typeId == 8){
			$oedajnahb = 'bajikattuttate_aidudi_zehn';
			$mothermary = 'gelluonduhogu_aidudi_zehn';
		}

		if($betCount < 1) $betCount = 1;
		if($amount <= 0) {
			$res['code'] = 7;
			$res['msg'] = "Invalid value for parameter 'Amount'";
			$res['msgCode'] = 101;
			http_response_code(200);
			echo json_encode($res);
			exit();
		}

		$samasye = "SELECT atadaaidi FROM ".$mothermary." ORDER BY kramasankhye DESC LIMIT 1";
		$samasyephalitansa = $conn->query($samasye);
		$samasyesreni = $samasyephalitansa ? mysqli_fetch_array($samasyephalitansa) : null;
		$currentIssue = $samasyesreni ? $samasyesreni['atadaaidi'] : $issuenumber;
		$targetIssue = !empty($currentIssue) ? $currentIssue : $issuenumber;

		$gtplode = explode(",",$gameType);
		$gtcnt = count($gtplode);
		$stplode = explode(",",$selectType);
		$stcnt = count($stplode);
		$totalamount = $amount * $betCount * $gtcnt * $stcnt;

		$balquery = "SELECT motta FROM shonu_kaichila WHERE balakedara = $shonuid";
		$balresult = $conn->query($balquery);
		$balarr = $balresult ? mysqli_fetch_array($balresult) : null;									
		$shonubalance = $balarr ? floatval($balarr['motta']) : 0;

		if($shonubalance >= $totalamount){
			$byabaharkarta = $shonuid;
			$sesabida = sprintf("%.2f", $totalamount * 0.98);
			$tathya = mysqli_query($conn,"INSERT INTO `".$oedajnahb."` (`byabaharkarta`,`kalaparichaya`,`prakar`,`ojana`,`menge`,`wettanzahl`,`ketebida`,`phalaphala`,`sesabida`,`tiarikala`) VALUES ('".$byabaharkarta."','".$targetIssue."','".$gameType."','".$selectType."','".$amount."','".$betCount."','".$totalamount."','perte','".$sesabida."','".$shnunc."')");
			if (!$tathya) {
				$res['code'] = 9;
				$res['msg'] = 'Bet placement failed';
				$res['msgCode'] = 12;
				http_response_code(200);
				echo json_encode($res);
				exit();
			}
			$mottanutan = $shonubalance - $totalamount;
			$nabikarana = "UPDATE shonu_kaichila set motta='$mottanutan' where balakedara='$byabaharkarta'";
			$conn->query($nabikarana);
			
			if (file_exists("commission.php")) include "commission.php";
			if (file_exists("vip.php")) include "vip.php";
			
			$res['data'] = null;
			$res['code'] = 0;
			$res['msg'] = 'Succeed';
			$res['msgCode'] = 0;
			http_response_code(200);
			echo json_encode($res);
		} else {
			$res['code'] = 1;
			$res['msg'] = 'Balance is not enough';
			$res['msgCode'] = 142;
			http_response_code(200);
			echo json_encode($res);
		}
	} else {		
		http_response_code(405);
		echo json_encode($res);
	}
?>