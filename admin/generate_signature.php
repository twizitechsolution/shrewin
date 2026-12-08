<?php

log_message("File included ");
function get_signature($params) {
    // Enable detailed error reporting
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    try {
        // Validate input
        if (!is_array($params)) {
            log_message("Invalid parameters format");
        }

        $required = ['memberCode', 'memberOrderNo', 'orderAmount', 'datetime'];
        foreach ($required as $field) {
            if (empty($params[$field])) {
                log_message("Missing required field: $field");
            }
        }

        // Add secret key
        $params['key'] = '7ad8530beb02478996978ad31ecbe509';

        $curl = curl_init();
        if ($curl === false) {
            log_message("cURL initialization failed");
        }

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://admin.tpaycloud.com/v1/outorder/makeSign',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($params),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'X-Requested-With: XMLHttpRequest'
            ],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_VERBOSE => true // Enable verbose output
        ]);

        $verbose = fopen('php://temp', 'w+');
        curl_setopt($curl, CURLOPT_STDERR, $verbose);

        $response = curl_exec($curl);
        $errno = curl_errno($curl);
        $error = curl_error($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        
        log_message("cURL response $response");
        
        if ($errno) {
            rewind($verbose);
            $verboseLog = stream_get_contents($verbose);
            log_message("cURL error ($errno)");
        }

        if ($httpCode !== 200) {
            log_message("API returned HTTP $httpCode");
        }

        $result = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            log_message("Invalid JSON response: " . json_last_error_msg());
        }

        if (empty($result['success'])) {
            log_message("API error: " . ($result['message'] ?? 'No error message'));
        }

        if (empty($result['data']['sign'])) {
            log_message("Signature missing in response");
        }

        return $result['data']['sign'];

    } catch (Exception $e) {
        // Log to PHP error log
        log_message("Signature Generation Error:");
        return null;
    } finally {
        if (isset($curl)) {
            curl_close($curl);
        }
    }
}