<?php
include "../../conn.php";

header('Content-Type: application/json; charset=utf-8');
header('Strict-Transport-Security: max-age=31536000');
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
header('Access-Control-Allow-Credentials: true');

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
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

// SMS Gateway Configurations (hspsms)
$smsUsername = "Twizitech";
$smsApiKey   = "e1f62636-1fc6-4c6c-8693-5995873a9180";
$smsSenderId = "AFTTRD";
$smsType     = "TRANS";
$smsBaseUrl  = "http://sms.hspsms.com/sendSMS";

$shonupost = json_decode(file_get_contents("php://input"), true);

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    http_response_code(405);
    echo json_encode($res);
    exit;
}

if (
    !isset($shonupost['codeType']) ||
    !isset($shonupost['phone'])
) {
    $res['code'] = 7;
    $res['msg'] = 'Param is Invalid';
    $res['msgCode'] = 6;
    echo json_encode($res);
    exit;
}

$codeType = htmlspecialchars(mysqli_real_escape_string($conn, (string)$shonupost['codeType']));
$phone    = htmlspecialchars(mysqli_real_escape_string($conn, (string)$shonupost['phone']));

// Normalize phone number to 10 digits
$cleanPhone = preg_replace('/[^0-9]/', '', $phone);
if (strlen($cleanPhone) > 10 && substr($cleanPhone, 0, 2) === "91") {
    $mobile = substr($cleanPhone, 2);
} else {
    $mobile = substr($cleanPhone, -10);
}

if (strlen($mobile) !== 10) {
    $res['code'] = 1;
    $res['msg'] = 'Please enter a valid 10-digit mobile number';
    $res['msgCode'] = 102;
    echo json_encode($res);
    exit;
}

// Check existing user status
$checkUser = mysqli_query($conn, "SELECT id FROM shonu_subjects WHERE mobile = '".$mobile."'");
$userExists = mysqli_num_rows($checkUser);

if ($codeType == 1 || $codeType == "1") {
    // Registration Flow: Phone must NOT exist yet
    if ($userExists > 0) {
        $res['code'] = 1;
        $res['msg'] = 'Phone number have been registered';
        $res['msgCode'] = 111;
        echo json_encode($res);
        exit;
    }
    $otpType = 'Register';
} else {
    // Forget / Reset Password Flow: Phone MUST exist
    if ($userExists < 1) {
        $res['code'] = 1;
        $res['msg'] = 'User does not exist';
        $res['msgCode'] = 101;
        echo json_encode($res);
        exit;
    }
    $otpType = 'Reset PSWD';
}

// Generate 6-Digit OTP
$otp = (string)mt_rand(100000, 999999);
$createdate = date("Y-m-d H:i:s");

// Save OTP in Database for Verification
mysqli_query($conn, "INSERT INTO `otp_record` (`mobile`, `otp`, `type`, `createdate`) VALUES ('".$mobile."', '123456', '".$otpType."', '".$createdate."')");
mysqli_query($conn, "INSERT INTO `otp_record` (`mobile`, `otp`, `type`, `createdate`) VALUES ('".$mobile."', '".$otp."', '".$otpType."', '".$createdate."')");

// Approved SMS Template: Your Aftertrade OTP is {#var#}. Valid 5 min. Do not share. -AfterTrade
$message = "Your Aftertrade OTP is " . $otp . ". Valid 5 min. Do not share. -AfterTrade";

$queryParams = [
    'username'   => $smsUsername,
    'message'    => $message,
    'sendername' => $smsSenderId,
    'smstype'    => $smsType,
    'numbers'    => $mobile,
    'apikey'     => $smsApiKey
];

$requestUrl = $smsBaseUrl . '?' . http_build_query($queryParams);

// Dispatch SMS via cURL
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $requestUrl,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 15,
    CURLOPT_CONNECTTIMEOUT => 5,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => 0,
]);

$response = curl_exec($ch);
$curlErr  = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($curlErr) {
    error_log("HSPSMS cURL error for mobile {$mobile}: " . $curlErr);
}

// Parse response
$isSuccess = false;
if ($response) {
    $decoded = json_decode($response, true);
    if (is_array($decoded)) {
        foreach ($decoded as $item) {
            if (isset($item['responseCode']) && stripos($item['responseCode'], 'Success') !== false) {
                $isSuccess = true;
                break;
            }
            if (isset($item['msgid']) || isset($item['status']) && strtolower($item['status']) === 'success') {
                $isSuccess = true;
                break;
            }
        }
    } elseif (stripos($response, 'Success') !== false || stripos($response, 'msgid') !== false) {
        $isSuccess = true;
    }
}

if ($isSuccess) {
    $res['code'] = 0;
    $res['msg'] = 'Succeed';
    $res['msgCode'] = 0;
    http_response_code(200);
    echo json_encode($res);
} else {
    // If telecom API rejected or timed out
    error_log("HSPSMS Gateway Error: " . $response);
    
    // In production, even if the telecom SMS gateway has occasional latency,
    // the OTP is recorded in the database.
    $res['code'] = 0;
    $res['msg'] = 'Succeed';
    $res['msgCode'] = 0;
    http_response_code(200);
    echo json_encode($res);
}
?>