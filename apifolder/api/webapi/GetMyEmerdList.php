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
	$pageNo = isset($shonupost['pageNo']) ? intval($shonupost['pageNo']) : (isset($shonupost['pageno']) ? intval($shonupost['pageno']) : 1);
	$pageSize = isset($shonupost['pageSize']) ? intval($shonupost['pageSize']) : (isset($shonupost['pagesize']) ? intval($shonupost['pagesize']) : 10);
	if ($pageNo <= 0) $pageNo = 1;
	if ($pageSize <= 0) $pageSize = 10;
	if ($typeId <= 0) $typeId = 1;

	$jayshriram = 'bajikattuttate';
	if($typeId == 2){
		$jayshriram = 'bajikattuttate_drei';
	}
	else if($typeId == 3){
		$jayshriram = 'bajikattuttate_funf';
	}
	else if($typeId == 4){
		$jayshriram = 'bajikattuttate30';
	}
	else if($typeId == 5){
		$jayshriram = 'bajikattuttate_zehn';
	}

	$bearer = isset($_SERVER['HTTP_AUTHORIZATION']) ? explode(" ", $_SERVER['HTTP_AUTHORIZATION']) : [];
	$author = isset($bearer[1]) ? $bearer[1] : (isset($bearer[0]) ? $bearer[0] : '');
	$shonuid = 0;
	if (!empty($author)) {
		$is_jwt_valid = is_jwt_valid($author);
		$data_auth = json_decode($is_jwt_valid, 1);
		if (isset($data_auth['status']) && $data_auth['status'] === 'Success' && isset($data_auth['payload']['id'])) {
			$shonuid = intval($data_auth['payload']['id']);
		}
	}

	$list = [];
	$totalCount = 0;

	if ($shonuid > 0) {
		$samatolana = ($pageNo - 1) * $pageSize;
		$samasye = "SELECT kalaparichaya, ojana, menge, wettanzahl, ketebida, phalaphala, sesabida, ergebnis, zufallig, tiarikala
		  FROM ".$jayshriram." WHERE byabaharkarta = $shonuid
		  ORDER BY parichaya DESC LIMIT $pageSize OFFSET $samatolana";
		$samasyephalitansa = $conn->query($samasye);
		
		if ($samasyephalitansa && $samasyephalitansa->num_rows > 0) {
			$i = 0;
			while ($row = $samasyephalitansa->fetch_assoc()) {
				if($row['ojana'] == 10) $ojana = 'red';
				else if($row['ojana'] == 11) $ojana = 'green';
				else if($row['ojana'] == 12) $ojana = 'violet';
				else if($row['ojana'] == 13) $ojana = 'big';
				else if($row['ojana'] == 14) $ojana = 'small';
				else $ojana = $row['ojana'];

				$state = 0;
				if ($row['phalaphala'] === 'gagner') {
					$state = 1;
				} else if ($row['phalaphala'] === 'perte' && $row['ergebnis'] === null) {
					$state = 2; // Pending draw
				}

				$list[] = [
					'orderNumber' => $i + 1,
					'issueNumber' => $row['kalaparichaya'],
					'amount' => floatval($row['menge']),
					'betCount' => intval($row['wettanzahl']),
					'realAmount' => floatval($row['ketebida']) * 0.98,
					'fee' => floatval($row['ketebida']) * 0.02,
					'number' => $row['ergebnis'] !== null ? intval($row['ergebnis']) : null,
					'selectType' => $ojana,
					'state' => $state,
					'profitAmount' => floatval($row['sesabida']),
					'premium' => $row['zufallig'],
					'gameType' => $typeId,
					'addTime' => $row['tiarikala'],
				];
				$i++;
			}
		}
		
		$cntQ = $conn->query("SELECT COUNT(*) as total FROM ".$jayshriram." WHERE byabaharkarta = $shonuid");
		$cntRow = $cntQ ? $cntQ->fetch_assoc() : ['total' => 0];
		$totalCount = intval($cntRow['total']);
	}

	$data['list'] = $list;
	$data['pageNo'] = $pageNo;
	$data['pageSize'] = $pageSize;
	$data['totalPage'] = ceil($totalCount / $pageSize);
	$data['totalCount'] = $totalCount;

	$res['data'] = $data;
	$res['code'] = 0;
	$res['msg'] = 'Succeed';
	$res['msgCode'] = 0;
	http_response_code(200);
	echo json_encode($res);
?>