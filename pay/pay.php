<?php

include 'db_connection.php';
date_default_timezone_set('Asia/Kolkata'); // Set timezone to Asia/Kolkata
// Logging function
function log_message($message) {
    $logEntry = date('Y-m-d H:i:s') . " - " . $message . PHP_EOL;
    file_put_contents('logs/pay_deposit_' . date('Y-m-d') . '.log', $logEntry, FILE_APPEND);
}

// Check if the request is GET
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $amount = isset($_GET['amount']) ? trim($_GET['amount']) : '';
    $userid = isset($_GET['uid']) ? trim($_GET['uid']) : '';
    $tyid   = isset($_GET['tyid']) ? trim($_GET['tyid']) : '';

    // Validate parameters
    if (empty($userid) || empty($amount) || !is_numeric($amount)) {
        header('Location: payment_status.php?status=closed');
        exit();
    }

    // Sanitize inputs
    $userid = $conn->real_escape_string($userid);
    $amount = number_format((float)$amount, 2, '.', '');
    $amount = strval($amount); // Convert to string explicitly


    // Fetch user details
    $sql = "SELECT mobile, email FROM shonu_subjects WHERE id = '$userid'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $user_mobile = $row['mobile'];
        $user_email = !empty($row['email']) ? $row['email'] : 'user@domain.com';
    } else {
        die('User not found');
    }

    // Generate unique transaction number
    $transactionNo = 'DDDD'.time();
    $method_name = 'Lpay';
    $created_at = date('Y-m-d H:i:s');

    // Insert into database
    $insertSql = "INSERT INTO thevani 
        (shonu, balakedara, motta, dharavahi, mula, payid, ullekha, duravani, ekikrtapavati, dinankavannuracisi, madari, pavatiaidi, sthiti) 
        VALUES 
        (NULL, '$userid', '$amount', '$transactionNo', '$method_name', '$tyid', 'random_ref_id', '$user_mobile', '$user_email', '$created_at', 1004, 2, 0)";

    if ($conn->query($insertSql) === TRUE) {
        $deposit_id = $conn->insert_id;
    } else {
        die('Error inserting deposit: ' . $conn->error);
    }

    // API Credentials
    $merchantId = "100333155";  // Ensure correct merchant ID
    $merchantKey = "4865933107d84c31b003957e6a24fddc";  // Replace with your real secret key

    // API Request Parameters
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $params = [
        "version"           => "1.0",
        "mch_order_no"      => $transactionNo,
        "mch_id"            => $merchantId,
        "pay_type"          => "105",
        "trade_amount"      => $amount,
        "notify_url"         => $scheme . "://" . $host . "/pay/callback.php",
        "order_date"        => $created_at,
        "goods_name"        => "ShreeWin",
    ];

    // Step 1: Generate Signature
    $signStr = buildSignStr($params, $merchantKey);
    
    $params["sign_type"] = "MD5";
    $params["sign"] = md5($signStr);

    // Log signature
    log_message("Raw Signature String: " . $signStr);
    log_message("Generated Signature: " . $params["sign"]);

    // Step 2: Send API Request
    $jsonPayload = $params;
    $url = "https://pay.aiffpay.com/pay/web";
    $response = sendPostRequest($url, $jsonPayload);

    // Debugging logs
    log_message("Request Payload: " . print_r($jsonPayload, true));

    log_message("API Response: " . $response);

    // Process API Response
    $responseData = json_decode($response, true);
    if ($responseData && isset($responseData['payInfo']) && !empty($responseData['payInfo'])) {
        header("Location: " . $responseData['payInfo']);
        exit();
    } else {
        die('Failed to create deposit: ' . json_encode($responseData));
    }
}

    /**
     * Build Signature String (Lexicographically sorted key-value pairs)
     */
    function buildSignStr($params, $key) {
        ksort($params); // Sort by ASCII order (lexicographical)
        $signStr = "";
        foreach ($params as $k => $v) {
            if ($v !== "" && $k !== "sign") { // Exclude empty values and existing sign key
                $signStr .= "$k=$v&";
            }
        }
        return $signStr . "key=" . $key; // Append secret key
    }

/**
 * Send POST Request to API
 */
/**
 * Send POST Request to API as Form Data
 */
function sendPostRequest($url, $payload) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/x-www-form-urlencoded"]);
    
    // Convert array to URL-encoded form data
    $postData = http_build_query($payload);
    
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    
    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        log_message("cURL Error: " . curl_error($ch));
        return json_encode(["error" => curl_error($ch)]);
    }

    curl_close($ch);
    return $response;
}


?>
