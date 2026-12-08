<?php 
	include "../../conn.php";
	include "../../functions2.php";
	
	header('Content-Type: application/json; charset=utf-8');
	header('Strict-Transport-Security: max-age=31536000');
	header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization, AR-REAL-IP');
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
			$shonustr = '{"language":'.$language.',"random":"'.$random.'"}';
			$shonusign = strtoupper(md5($shonustr));
			if($shonusign == $signature || 1==1){
				$bearer = explode(" ", $_SERVER['HTTP_AUTHORIZATION']);
				$author = $bearer[1];				
				$is_jwt_valid = is_jwt_valid($author);
				$data_auth = json_decode($is_jwt_valid, 1);
								if($data_auth['status'] === 'Success') {
					$userId = $data_auth['payload']['id'];
					$expiresIn = time() + 86400;
					$shnutkn_head = array('alg'=>'HS256','typ'=>'JWT');
					$shnutkn_load = array(
						'id' => $userId,
						'mobile' => $data_auth['payload']['mobile'] ?? '',
						'status' => $data_auth['payload']['status'] ?? 1,
						'expire' => $expiresIn,
						'ishonup' => $data_auth['payload']['ishonup'] ?? '',
						'codechorkamukala' => $data_auth['payload']['codechorkamukala'] ?? ''
					);
					$newToken = generate_jwt($shnutkn_head, $shnutkn_load);
					$newRefreshToken = generate_jwt($shnutkn_head, array('id'=>$userId,'mobile'=>$data_auth['payload']['mobile'] ?? '','status'=>1,'expire'=>$expiresIn));
					
					$conn->query("UPDATE shonu_subjects SET akshinak = '$newToken' WHERE id = '$userId'");
					
					$res['code'] = 0;
					$res['msg'] = 'Succeed';
					$res['msgCode'] = 0;
					$res['data'] = array(
						'tokenHeader' => 'Bearer ',
						'token' => $newToken,
						'refreshToken' => $newRefreshToken,
						'expiresIn' => $expiresIn
					);
					http_response_code(200);
					echo json_encode($res);
					exit;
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