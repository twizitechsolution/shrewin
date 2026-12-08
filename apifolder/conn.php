<?php
ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);


/*

This file contains database config.phpuration assuming you are running mysql using user "root" and password ""

*/

date_default_timezone_set('Asia/Kolkata');



define('DB_SERVER', 'localhost');

define('DB_USERNAME', 'shreewin-user');

define('DB_PASSWORD', '68e70840876a88');

define('DB_NAME', 'shreewin-user');



// Try connecting to the Database

$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);



//Check the connection

if($conn == false){

    die('Error: Cannot connect');

    Echo"Fail";

}




// Fix Apache stripping Authorization header across all API endpoints
if (!isset($_SERVER['HTTP_AUTHORIZATION']) || empty($_SERVER['HTTP_AUTHORIZATION'])) {
    if (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $_SERVER['HTTP_AUTHORIZATION'] = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    } elseif (function_exists('apache_request_headers')) {
        $reqHeaders = apache_request_headers();
        if (isset($reqHeaders['Authorization'])) {
            $_SERVER['HTTP_AUTHORIZATION'] = $reqHeaders['Authorization'];
        } elseif (isset($reqHeaders['authorization'])) {
            $_SERVER['HTTP_AUTHORIZATION'] = $reqHeaders['authorization'];
        }
    }
}

// Dynamic Base URL Resolution (Adapts automatically to https://drim1.com or localhost)
if (!function_exists('get_site_base_url')) {
    function get_site_base_url() {
        $isHttps = (
            (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
            (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) ||
            (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ||
            (isset($_SERVER['HTTP_CF_VISITOR']) && strpos($_SERVER['HTTP_CF_VISITOR'], 'https') !== false)
        );
        $scheme = $isHttps ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'drim1s.com';
        return $scheme . $host;
    }
}
$BASE_SITE_URL = get_site_base_url();

?>