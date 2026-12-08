<?php
header('Content-Type: application/json');
$auth = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
$all_headers = function_exists('apache_request_headers') ? apache_request_headers() : [];
echo json_encode([
    'HTTP_AUTHORIZATION' => $auth,
    'apache_request_headers' => $all_headers,
    'SERVER_AUTH' => array_filter($_SERVER, function($k) { return stripos($k, 'auth') !== false; }, ARRAY_FILTER_USE_KEY)
]);
