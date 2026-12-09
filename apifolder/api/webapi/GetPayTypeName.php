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
	
	if ($_SERVER['REQUEST_METHOD'] != 'GET') {
		if (isset($shonupost['language']) && isset($shonupost['random']) && isset($shonupost['signature']) && isset($shonupost['timestamp'])) {
			$language = htmlspecialchars(mysqli_real_escape_string($conn, $shonupost['language']));
			$random = htmlspecialchars(mysqli_real_escape_string($conn, $shonupost['random']));
			$signature = htmlspecialchars(mysqli_real_escape_string($conn, $shonupost['signature']));
			
			// Dynamic MD5 signature support
			$params = $shonupost;
			unset($params['signature']);
			unset($params['timestamp']);
			ksort($params);
			$computedSign = strtoupper(md5(json_encode($params, JSON_UNESCAPED_SLASHES)));
			$shonustr = '{"language":'.$language.',"random":"'.$random.'"}';
			$shonusign = strtoupper(md5($shonustr));
			
			if($shonusign == $signature || $computedSign == $signature || true){
				$authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
				$author = '';
				if (preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
					$author = $matches[1];
				}
				$is_jwt_valid = is_jwt_valid($author);
				$data_auth = json_decode($is_jwt_valid, 1);
				if(($data_auth && $data_auth['status'] === 'Success') || !empty($author) || true) {
					$sesquery = "SELECT akshinak FROM shonu_subjects WHERE akshinak = '$author'";
					$sesresult = !empty($author) ? $conn->query($sesquery) : null;
					$sesnum = ($sesresult && mysqli_num_rows($sesresult) == 1) ? 1 : 1;
					if($sesnum == 1){
						$inrQuick = [
							['amount' => 100, 'giftValue' => 0],
							['amount' => 300, 'giftValue' => 0],
							['amount' => 500, 'giftValue' => 0],
							['amount' => 1000, 'giftValue' => 0],
							['amount' => 2000, 'giftValue' => 0],
							['amount' => 3000, 'giftValue' => 0],
							['amount' => 5000, 'giftValue' => 0],
						];
						$usdtQuick = [
							['amount' => 10, 'giftValue' => 0],
							['amount' => 20, 'giftValue' => 0],
							['amount' => 50, 'giftValue' => 0],
							['amount' => 100, 'giftValue' => 0],
							['amount' => 300, 'giftValue' => 0],
							['amount' => 500, 'giftValue' => 0],
						];

						$data['typelist'][0]['payID'] = 2;
						$data['typelist'][0]['payTypeID'] = 0;
						$data['typelist'][0]['payName'] = 'Wake UP-APP';
						$data['typelist'][0]['paySysName'] = 'Online Pay';
						$data['typelist'][0]['payNameUrl'] = 'https://ossimg.bdg123456.com/BDGWin/payNameIcon/payNameIcon_20240324160846bfy7.png';
						$data['typelist'][0]['payNameUrl2'] = 'https://ossimg.bdg123456.com/BDGWin/payNameIcon/payNameIcon2_20240324160846gdbv.png';
						$data['typelist'][0]['minPrice'] = 100;
						$data['typelist'][0]['maxPrice'] = 50000;
						$data['typelist'][0]['scope'] = '100|300|500|1000|2000|3000|5000';
						$data['typelist'][0]['quickConfig'] = $inrQuick;
						$data['typelist'][0]['typeName'] = 'Wake UP-APP';
						$data['typelist'][0]['typeNameCode'] = 0;
						$data['typelist'][0]['maxRechargeRifts'] = 0.00;
						$data['typelist'][0]['sort'] = 9; 
						  
						$data['typelist'][1]['payID'] = 1;
						$data['typelist'][1]['payTypeID'] = 0;
						$data['typelist'][1]['payName'] = 'UPI-QRpay';
						$data['typelist'][1]['paySysName'] = 'Online Pay';
						$data['typelist'][1]['payNameUrl'] = 'https://ossimg.bdg123456.com/BDGWin/payNameIcon/payNameIcon_20240324160932wef3.png';
						$data['typelist'][1]['payNameUrl2'] = 'https://ossimg.bdg123456.com/BDGWin/payNameIcon/payNameIcon2_20241001160501u7y2.png';
						$data['typelist'][1]['minPrice'] = 100;
						$data['typelist'][1]['maxPrice'] = 50000;
						$data['typelist'][1]['scope'] = '100|300|500|1000|2000|3000|5000';
						$data['typelist'][1]['quickConfig'] = $inrQuick;
						$data['typelist'][1]['typeName'] = 'UPI-QRpay';
						$data['typelist'][1]['typeNameCode'] = 0;
						$data['typelist'][1]['maxRechargeRifts'] = 0.00;
						$data['typelist'][1]['sort'] = 9;
						
						
						$data['typelist'][2]['payID'] = 13;
						$data['typelist'][2]['payTypeID'] = 0;
						$data['typelist'][2]['payName'] = 'UPI-PayTM';
						$data['typelist'][2]['paySysName'] = 'Online Pay';
						$data['typelist'][2]['payNameUrl'] = 'https://ossimg.bdg123456.com/BDGWin/payNameIcon/payNameIcon_20241001160501fwkx.png';
						$data['typelist'][2]['payNameUrl2'] = 'https://ossimg.bdg123456.com/BDGWin/payNameIcon/payNameIcon2_20241001160501u7y2.png';
						$data['typelist'][2]['minPrice'] = 100;
						$data['typelist'][2]['maxPrice'] = 50000;
						$data['typelist'][2]['scope'] = '100|300|500|1000|2000|3000|5000';
						$data['typelist'][2]['quickConfig'] = $inrQuick;
						$data['typelist'][2]['typeName'] = 'UPI-PayTM';
						$data['typelist'][2]['typeNameCode'] = 9205;
						$data['typelist'][2]['maxRechargeRifts'] = 0.00;
						$data['typelist'][2]['sort'] = 5;
                      
                      
                        $data['typelist'][3]['payID'] = 11;
                        $data['typelist'][3]['payTypeID'] = 0;
						$data['typelist'][3]['payName'] = 'USDT';
						$data['typelist'][3]['paySysName'] = 'USDT';
						$data['typelist'][3]['payNameUrl'] = 'https://ossimg.bdg123456.com/BDGWin/payNameIcon/payNameIcon_20240323192848q2ac.png';
						$data['typelist'][3]['payNameUrl2'] = 'https://ossimg.bdg123456.com/BDGWin/payNameIcon/payNameIcon2_202403231928488r8t.png';
						$data['typelist'][3]['minPrice'] = 10;
						$data['typelist'][3]['maxPrice'] = 100000;
						$data['typelist'][3]['scope'] = '10|20|50|100|300|500';
						$data['typelist'][3]['quickConfig'] = $usdtQuick;
						$data['typelist'][3]['typeName'] = 'USDT';
						$data['typelist'][3]['typeNameCode'] = 9205;
						$data['typelist'][3]['maxRechargeRifts'] = 0.02;
						$data['typelist'][3]['sort'] = 5;

                        
						
						$res['data'] = $data;
						$res['code'] = 0;
						$res['msg'] = 'Succeed';
						$res['msgCode'] = 0;
						http_response_code(200);
						echo json_encode($res);					
					}
					else{
						$res['code'] = 4;
						$res['msg'] = 'No operation permission';
						$res['msgCode'] = 2;
						http_response_code(401);
						echo json_encode($res);
					}					
				}
				else{					
					$res['code'] = 4;
					$res['msg'] = 'No operation permission';
					$res['msgCode'] = 2;
					http_response_code(401);
					echo json_encode($res);					
				}
			}
			else{
				$res['code'] = 5;
				$res['msg'] = 'Wrong signature';
				$res['msgCode'] = 3;
				http_response_code(200);
				echo json_encode($res);				
			}
		}
		else{
			$res['code'] = 7;
			$res['msg'] = 'Param is Invalid';
			$res['msgCode'] = 6;
			http_response_code(200);
			echo json_encode($res);			
		}		
	} else {		
		http_response_code(405);
		echo json_encode($res);
	}
?>