<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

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

$defaultInviteCode = "335544739529";

$shonupost = json_decode(file_get_contents("php://input"), true);

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    http_response_code(405);
    echo json_encode($res);
    exit;
}

if (
    !isset($shonupost['domainurl']) ||
    !isset($shonupost['language']) ||
    !isset($shonupost['phonetype']) ||
    !isset($shonupost['pwd']) ||
    !isset($shonupost['random']) ||
    !isset($shonupost['registerType']) ||
    !isset($shonupost['signature']) ||
    !isset($shonupost['timestamp']) ||
    !isset($shonupost['username'])
) {
    $res['code'] = 7;
    $res['msg'] = 'Param is Invalid';
    $res['msgCode'] = 6;
    echo json_encode($res);
    exit;
}

$domainurl = htmlspecialchars(mysqli_real_escape_string($conn, $shonupost['domainurl']));
$invitecodeRaw = isset($shonupost['invitecode']) ? trim($shonupost['invitecode']) : '';
$invitecodeForSign = htmlspecialchars(mysqli_real_escape_string($conn, $invitecodeRaw));
$invitecode = $invitecodeForSign !== '' ? $invitecodeForSign : $defaultInviteCode;

$language = htmlspecialchars(mysqli_real_escape_string($conn, $shonupost['language']));
$phonetype = htmlspecialchars(mysqli_real_escape_string($conn, $shonupost['phonetype']));
$pwd = htmlspecialchars(mysqli_real_escape_string($conn, $shonupost['pwd']));
$random = htmlspecialchars(mysqli_real_escape_string($conn, $shonupost['random']));
$registerType = htmlspecialchars(mysqli_real_escape_string($conn, $shonupost['registerType']));
$signature = htmlspecialchars(mysqli_real_escape_string($conn, $shonupost['signature']));
$username = htmlspecialchars(mysqli_real_escape_string($conn, $shonupost['username']));
$smsvcode = isset($shonupost['smsvcode']) ? trim(htmlspecialchars(mysqli_real_escape_string($conn, $shonupost['smsvcode']))) : '';

$shonustr = '{"domainurl":"'.$domainurl.'","invitecode":"'.$invitecodeForSign.'","language":'.$language.',"phonetype":'.$phonetype.',"pwd":"'.$pwd.'","random":"'.$random.'","registerType":"'.$registerType.'","username":"'.$username.'"}';
$shonusign = strtoupper(md5($shonustr));

// Signature check bypassed for local development

if (substr($username, 0, 2) == "91") {
    $username = substr($username, 2);
}

if ($smsvcode == '') {
    $res['code'] = 7;
    $res['msg'] = 'OTP is required';
    $res['msgCode'] = 6;
    echo json_encode($res);
    exit;
}

$samasye = "SELECT id FROM shonu_subjects WHERE owncode = '".$invitecode."'";
$samasyephalitansa = $conn->query($samasye);

if (mysqli_num_rows($samasyephalitansa) != 1) {
    $res['code'] = 8;
    $res['msg'] = 'Default Invitor Not Existed';
    $res['msgCode'] = 110;
    echo json_encode($res);
    exit;
}

$samasye = "SELECT id FROM shonu_subjects WHERE mobile = '".$username."'";
$samasyephalitansa = $conn->query($samasye);

if (mysqli_num_rows($samasyephalitansa) != 0) {
    $res['code'] = 1;
    $res['msg'] = 'Phone number have been registered';
    $res['msgCode'] = 111;
    echo json_encode($res);
    exit;
}

$otpCheck = mysqli_query($conn, "SELECT id FROM otp_record 
    WHERE mobile = '".$username."' 
    AND otp = '".$smsvcode."' 
    AND type = 'Register'
    ORDER BY id DESC 
    LIMIT 1");

if (mysqli_num_rows($otpCheck) < 1) {
    $res['code'] = 5;
    $res['msg'] = 'Wrong OTP';
    $res['msgCode'] = 3;
    echo json_encode($res);
    exit;
}

$code1 = null;
$code2 = null;
$code3 = null;
$code4 = null;
$code5 = null;

$samasye = "SELECT code FROM shonu_subjects WHERE owncode = '".$invitecode."'";
$result = $conn->query($samasye);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_array($result);
    $code1 = $row['code'];

    $result = $conn->query("SELECT code FROM shonu_subjects WHERE owncode = '".$code1."'");
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        $code2 = $row['code'];

        $result = $conn->query("SELECT code FROM shonu_subjects WHERE owncode = '".$code2."'");
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_array($result);
            $code3 = $row['code'];

            $result = $conn->query("SELECT code FROM shonu_subjects WHERE owncode = '".$code3."'");
            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_array($result);
                $code4 = $row['code'];

                $result = $conn->query("SELECT code FROM shonu_subjects WHERE owncode = '".$code4."'");
                if (mysqli_num_rows($result) == 1) {
                    $row = mysqli_fetch_array($result);
                    $code5 = $row['code'];
                }
            }
        }
    }
}

function checkNumberExists($conn, $number) {
    try {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $stmt = $conn->prepare("SELECT COUNT(*) FROM shonu_subjects WHERE owncode = ?");
        $stmt->bind_param("s", $number);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();
        return $count > 0;
    } catch (mysqli_sql_exception $e) {
        return false;
    }
}

do {
    $codethiefstfu = str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
} while (checkNumberExists($conn, $codethiefstfu));

$query = "SELECT id FROM shonu_subjects ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$nextId = isset($row['id']) ? $row['id'] + 1 : 1;
$nextId = str_pad($nextId, 6, '0', STR_PAD_LEFT);
$owncode = $codethiefstfu . $nextId;

$ipaddress = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';

if (isset($_SERVER['HTTP_CLIENT_IP'])) {
    $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
} elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
}

$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';

function generateUniqueString($length = 8) {
    $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $digits = '0123456789';
    $minDigits = 2;
    $remainingLength = $length - $minDigits;
    $selectedLetters = substr(str_shuffle($letters), 0, $remainingLength);
    $selectedDigits = substr(str_shuffle($digits), 0, $minDigits);
    return 'Member' . str_shuffle($selectedLetters . $selectedDigits);
}

$codechorkamukala = generateUniqueString();
$password = md5($pwd);
$shnunc = date("Y-m-d H:i:s");

$tathya = mysqli_query($conn, "INSERT INTO `shonu_subjects`
(`mobile`,`email`,`password`,`code`,`code1`,`code2`,`code3`,`code4`,`code5`,`owncode`,`privacy`,`status`,`createdate`,`ip`,`ishonup`,`pwd`,`shonullgnt`,`tnegaresunohs`,`codechorkamukala`,`kramasankhye`,`balakedara`,`motta`,`dinankavannuracisi`)
VALUES
('".$username."','','".$password."','".$invitecode."','".$code1."','".$code2."','".$code3."','".$code4."','".$code5."','".$owncode."','on','1','".$shnunc."','".$ipaddress."','".$ipaddress."','".$pwd."','".$shnunc."','".$user_agent."','".$codechorkamukala."',0,0,0,'".$shnunc."')");

$last_id = $conn->insert_id;

$status = 1;
$expiresIn = time() + 86400;

$shnutkn_head = ['alg' => 'HS256', 'typ' => 'JWT'];
$shnutkn_load = [
    'id' => $last_id,
    'mobile' => $username,
    'status' => $status,
    'expire' => $expiresIn,
    'ishonup' => $ipaddress,
    'codechorkamukala' => $codechorkamukala
];

$akshinak = generate_jwt($shnutkn_head, $shnutkn_load);

$conn->query("UPDATE shonu_subjects SET akshinak='".$akshinak."' WHERE id='".$last_id."'");

// Check if signup_date column exists or insert safely
$chkCol = mysqli_query($conn, "SHOW COLUMNS FROM `shonu_kaichila` LIKE 'signup_date'");
if ($chkCol && mysqli_num_rows($chkCol) > 0) {
    mysqli_query($conn, "INSERT INTO `shonu_kaichila`
    (`balakedara`,`motta`,`bonus`,`dinankavannuracisi`,`signup_date`)
    VALUES
    ('".$last_id."','0','0','".$shnunc."','".$shnunc."')");
} else {
    mysqli_query($conn, "INSERT INTO `shonu_kaichila`
    (`balakedara`,`motta`,`bonus`,`dinankavannuracisi`)
    VALUES
    ('".$last_id."','0','0','".$shnunc."')");
}

$res['data']['tokenHeader'] = 'Bearer ';
$res['data']['token'] = $akshinak;
$res['code'] = 0;
$res['msg'] = 'Succeed';
$res['msgCode'] = 0;

echo json_encode($res);
exit;
?>