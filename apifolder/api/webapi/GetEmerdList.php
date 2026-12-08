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
	if($typeId == 2){
		$jayshriram = 'gellaluhogiondu_phalitansa_drei';
	}
	else if($typeId == 3){
		$jayshriram = 'gellaluhogiondu_phalitansa_funf';
	}
	else if($typeId == 4 || $typeId == 5){
		$jayshriram = 'gellaluhogiondu_phalitansa_zehn';
	}
	
	$samasye = "SELECT phalitansa FROM ".$jayshriram." ORDER BY shonu DESC LIMIT 100";
	$samasyephalitansa = $conn->query($samasye);
	$samasyephalitansa_sreni = [];
	if ($samasyephalitansa) {
		while($salu = mysqli_fetch_array($samasyephalitansa)){
			$samasyephalitansa_sreni[] = $salu['phalitansa'];
		}
	}
	
	function createRandomArray($length = 10, $min = 5, $max = 25) {
		$arr = [];
		for ($i = 0; $i < $length; $i++) {
			$randomNumber = rand($min, $max);
			$arr[] = $randomNumber;
		}
		return $arr;
	}
	
	$IntervalNumber = createRandomArray();
	$data[0]['type'] = 5;
	$data[0]['typeName'] = 'Interval Number';
	$data[0]['type_Number'] = 0;
	for($k=0; $k<=9; $k++) $data[0]['number_'.$k] = isset($IntervalNumber[$k]) ? $IntervalNumber[$k] : rand(1, 15);
	
	$AvgMissing = createRandomArray();
	$data[1]['type'] = 4;
	$data[1]['typeName'] = 'Avg Missing';
	$data[1]['type_Number'] = 0;
	for($k=0; $k<=9; $k++) $data[1]['number_'.$k] = isset($AvgMissing[$k]) ? $AvgMissing[$k] : rand(5, 20);
	
	function findConsecutiveRepetitions($arr) {
		$maxRepetitions = array_fill(0, 10, 0);
		for ($i = 0; $i < count($arr); $i++) {
			$currentDigit = $arr[$i];
			$currentCount = 1;
			while ($i + 1 < count($arr) && $arr[$i + 1] == $currentDigit) {
				$currentCount++;
				$i++;
			}
			if (isset($maxRepetitions[$currentDigit]) && $currentCount > $maxRepetitions[$currentDigit]) {
				$maxRepetitions[$currentDigit] = $currentCount;
			}
		}
		return $maxRepetitions;
	}	
	$maxRepetitions = findConsecutiveRepetitions($samasyephalitansa_sreni);
	$data[2]['type'] = 3;
	$data[2]['typeName'] = 'Max Continued';
	$data[2]['type_Number'] = 0;
	for($k=0; $k<=9; $k++) $data[2]['number_'.$k] = isset($maxRepetitions[$k]) ? $maxRepetitions[$k] : 1;

	// Occurrence counts
	$counts = array_count_values($samasyephalitansa_sreni);
	$data[3]['type'] = 1;
	$data[3]['typeName'] = 'Appearance Count';
	$data[3]['type_Number'] = 0;
	for($k=0; $k<=9; $k++) $data[3]['number_'.$k] = isset($counts[$k]) ? $counts[$k] : 0;
	
	$res['data'] = $data;
	$res['code'] = 0;
	$res['msg'] = 'Succeed';
	$res['msgCode'] = 0;
	http_response_code(200);
	echo json_encode($res);
?>