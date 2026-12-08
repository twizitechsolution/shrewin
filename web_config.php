<?php
header('Content-Type: application/javascript; charset=utf-8');
$isHttps = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
    (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) ||
    (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
);
$scheme = $isHttps ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$apiUrl = $scheme . '://' . $host . '/apifolder';
echo 'window._domain={"checkApiDomain":false,"checkApk":true,"VITE_SAAS_API_URL":"","VITE_SAAS_JSON_URL":"","VITE_API_URL":"' . $apiUrl . '","pwaDomain":""};';
