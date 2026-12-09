<?php
// db_connection.php

// Database configuration
$host = 'localhost'; 
$db_name = 'shreewin-user';
$db_user = 'shreewin-user';
$db_pass = '68e70840876a88';

// Create connection
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset and IST timezone
$conn->set_charset('utf8mb4');
@$conn->query("SET time_zone = '+05:30'");
?>
