<?php
// Test data matching your example
$testData = [
    'memberCode' => '174245815711813',
    'amount' => '350.0000',
    'datetime' => '20250331075628',
    'orderNo' => 'W2025033117434413651075',
    'returncode' => '33',
    'transactionNo' => 'F17434446684921777890',
    'sign' => '9F6836CAC5DB4E63B4F885B894D9FDE4',
    'attach' => 'fail'
];

// Convert to JSON
$jsonData = json_encode($testData);

// Initialize cURL
$ch = curl_init();

// Set cURL options
curl_setopt($ch, CURLOPT_URL, 'https://drim1.com//pay/tpay_notify.php');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen($jsonData)
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute and get response
$response = curl_exec($ch);

// Check for errors
if (curl_errno($ch)) {
    echo 'Curl error: ' . curl_error($ch);
} else {
    echo "Response from gateway:\n";
    print_r($response);
}

// Close cURL
curl_close($ch);
?>