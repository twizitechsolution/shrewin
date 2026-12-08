<?php
error_reporting(E_ALL);
ini_set('display_errors', 0); // Hide errors in production to avoid leaking JSON corruption

define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!file_exists('logs')) {
    mkdir('logs', 0755, true);
}

function log_message($message) {
    file_put_contents('logs/gateway_withdrawal_' . date('Y-m-d') . '.log', date('Y-m-d H:i:s') . " - $message" . PHP_EOL, FILE_APPEND);
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$withdrawalId = intval($_POST['id'] ?? 0);

log_message("Starting withdrawal for ID: $withdrawalId");

if (empty($username) || empty($password) || $withdrawalId <= 0) {
    log_message("Invalid parameters - Username: $username, WithdrawalID: $withdrawalId");
    die(json_encode(['success' => false, 'message' => 'Invalid request parameters', 'code' => 'invalid_params']));
}

log_message("Verifying admin credentials for: $username");

try {
    // 1. Authenticate Admin safely with bcrypt/md5 compatibility
    $stmt_admin = $pdo->prepare("SELECT * FROM nirvahaka_shonu WHERE (hesaru = ? OR nirvahaka_hesaru = ?) AND sthiti = '1'");
    $stmt_admin->execute([$username, $username]);
    $admin = $stmt_admin->fetch();

    if (!$admin) {
        log_message("Authentication failed (Admin not found): $username");
        die(json_encode(['success' => false, 'message' => 'Authentication failed', 'code' => 'auth_failed']));
    }

    $password_valid = false;
    $needs_rehash = false;
    $stored_hash = $admin['guptapada'];

    // Verify password
    if (strpos($stored_hash, '$2y$') === 0) {
        if (password_verify($password, $stored_hash)) {
            $password_valid = true;
            if (password_needs_rehash($stored_hash, PASSWORD_BCRYPT)) {
                $needs_rehash = true;
            }
        }
    } else {
        if (md5($password) === $stored_hash) {
            $password_valid = true;
            $needs_rehash = true;
        }
    }

    if (!$password_valid) {
        log_message("Authentication failed (Invalid password): $username");
        die(json_encode(['success' => false, 'message' => 'Authentication failed', 'code' => 'auth_failed']));
    }

    // Auto-rehash password to bcrypt if needed
    if ($needs_rehash) {
        $new_hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt_update_pwd = $pdo->prepare("UPDATE `nirvahaka_shonu` SET `guptapada` = ? WHERE `unohs` = ?");
        $stmt_update_pwd->execute([$new_hash, $admin['unohs']]);
        log_message("Admin password rehashed successfully for: $username");
    }

    // 2. Fetch withdrawal details
    log_message("Fetching withdrawal data for ID: $withdrawalId");
    $stmt_with = $pdo->prepare("SELECT dharavahi AS order_number, gateway_status FROM hintegedukolli WHERE shonu = ? FOR UPDATE");
    $stmt_with->execute([$withdrawalId]);
    $withdrawalData = $stmt_with->fetch();

    if (!$withdrawalData) {
        log_message("Withdrawal not found for ID: $withdrawalId");
        die(json_encode(['success' => false, 'message' => 'Withdrawal not found', 'code' => 'invalid_withdrawal']));
    }

    if ($withdrawalData['gateway_status'] != 0 && $withdrawalData['gateway_status'] !== NULL) {
        log_message("Withdrawal already processed for ID: $withdrawalId");
        die(json_encode(['success' => false, 'message' => 'Withdrawal already processed', 'code' => 'already_processed']));
    }

    // 3. Initiate Gateway Payout Call
    $memberCode         = "100333155";
    $merchantKey        = "UWA1UQFEPDAIB3MCKXXQTCGK5L8VUN7E";
    $memberOrderNo      = $withdrawalData['order_number'];
    
    $raw_amount = floatval($_POST['amount'] ?? 0);
    $orderAmount        = (int) round($raw_amount * 0.97); // 3% gateway deduction
    
    $orderUsername      = trim($_POST['beneficiary'] ?? '');
    $orderCardNo        = trim($_POST['account'] ?? '');
    $ifscCode           = trim($_POST['ifsc'] ?? '');
    $created_at         = date('Y-m-d H:i:s');

    $params = [
        "mch_id"            => $memberCode,
        "mch_transferId"    => $memberOrderNo,
        "transfer_amount"   => $orderAmount,
        "apply_date"        => $created_at,
        "bank_code"         => "IDPT0001",
        "receive_name"      => $orderUsername,
        "receive_account"   => $orderCardNo,
        "remark"            => $ifscCode,
        "back_url"          => (isset($_SERVER['HTTP_HOST']) ? ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] : 'https://drim1.com') . '/pay/tpay_notify.php'
    ];

    log_message("Generating signature for order: $memberOrderNo");

    function buildSignStr($params, $key) {
        ksort($params); 
        $signStr = "";
        foreach ($params as $k => $v) {
            if ($v !== "" && $k !== "sign") { 
                $signStr .= "$k=$v&";
            }
        }
        return $signStr . "key=" . $key; 
    }

    $signStr = buildSignStr($params, $merchantKey);
    $postData = $params;
    $postData['sign_type']   = "MD5";
    $postData['sign']       = md5($signStr);

    log_message("Sending request payload to AIFFPay");

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://pay.aiffpay.com/pay/transfer',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($postData),
        CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);

    $response   = curl_exec($curl);
    $error      = curl_error($curl);
    $httpCode   = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    log_message("Response - HTTP Code: $httpCode, Response: $response");

    if ($error) {
        log_message("Gateway connection failed: $error");
        die(json_encode(['success' => false, 'message' => 'Gateway connection failed', 'code' => 'gateway_error']));
    }

    $responseData = json_decode($response, true);
    if (!$responseData) {
        log_message("Invalid gateway response: $response");
        die(json_encode(['success' => false, 'message' => 'Invalid gateway response', 'code' => 'invalid_response']));
    }

    if ($responseData['tradeResult'] == '0' || strtolower($responseData['respCode']) == 'SUCCESS') {
        $orderNo = $responseData['merTransferId'] ?? $memberOrderNo;

        // Update databases using PDO prepared statements
        $stmt1 = $pdo->prepare("UPDATE hintegedukolli SET old_dharavahi = ? WHERE dharavahi = ?");
        $stmt1->execute([$memberOrderNo, $memberOrderNo]);

        $stmt2 = $pdo->prepare("UPDATE hintegedukolli SET dharavahi = ? WHERE old_dharavahi = ?");
        $stmt2->execute([$orderNo, $memberOrderNo]);

        $stmt3 = $pdo->prepare("UPDATE hintegedukolli SET gateway_status = 1, processed_by = ?, remarks = 'Payment is processed with our partner bank. Please Wait' WHERE shonu = ?");
        $stmt3->execute([$username, $withdrawalId]);

        // Log action
        log_activity($pdo, $admin['unohs'], "gateway_withdraw_initiate", $withdrawalId, "Initiated gateway payout for withdrawal ID: $withdrawalId, Order: $orderNo, Amount: $orderAmount");

        echo json_encode([
            'success' => true,
            'message' => 'Payment initiated successfully',
            'reference' => $orderNo,
            'response_data' => $responseData
        ]);
        exit();
    } else {
        $errMsg = $responseData['errorMsg'] ?? 'Unknown error';
        log_message("Payment failed: " . $errMsg);
        echo json_encode([
            'success' => false,
            'message' => $errMsg,
            'gateway_code' => $responseData['respCode'] ?? '',
            'response_data' => $responseData
        ]);
        exit();
    }

} catch (\Exception $e) {
    log_message("System exception: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'System processing error occurred.', 'code' => 'system_error']);
}
?>