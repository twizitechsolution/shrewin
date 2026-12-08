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

	$jayshriram = 'gellaluhogiondu_phalitansa';
	if($typeId == 2){
		$jayshriram = 'gellaluhogiondu_phalitansa_drei';
	}
	else if($typeId == 3){
		$jayshriram = 'gellaluhogiondu_phalitansa_funf';
	}
	else if($typeId == 4){
		$jayshriram = 'gellaluhogiondu_phalitansa30';
	}
	else if($typeId == 5){
		$jayshriram = 'gellaluhogiondu_phalitansa_zehn';
	}

	$samatolana = ($pageNo - 1) * $pageSize;
	$samasye = "SELECT kalaparichaya, phalitansa, banna, bele
	  FROM ".$jayshriram."
	  ORDER BY shonu DESC LIMIT $pageSize OFFSET $samatolana";
	$samasyephalitansa = $conn->query($samasye);
	
	$list = [];
	if ($samasyephalitansa && $samasyephalitansa->num_rows > 0) {
		while ($row = $samasyephalitansa->fetch_assoc()) {
			$list[] = [
				'issueNumber' => $row['kalaparichaya'],
				'number' => $row['phalitansa'],
				'colour' => $row['banna'],
				'premium' => $row['bele'],
			];
		}
	}
	
	$samasye_ondu = "SELECT COUNT(*) as total FROM ".$jayshriram;
	$samasyephalitansa_ondu = $conn->query($samasye_ondu);
	$row_count = $samasyephalitansa_ondu ? $samasyephalitansa_ondu->fetch_assoc() : ['total' => 0];
	$samasyephalitansa_sankhye = intval($row_count['total']);
	
	$data['list'] = $list;
	$data['pageNo'] = $pageNo;
	$data['pageSize'] = $pageSize;
	$data['totalPage'] = ceil($samasyephalitansa_sankhye / $pageSize);
	$data['totalCount'] = $samasyephalitansa_sankhye;
	
	$res['data'] = $data;
	$res['code'] = 0;
	$res['msg'] = 'Succeed';
	$res['msgCode'] = 0;
	http_response_code(200);
	echo json_encode($res);
?>