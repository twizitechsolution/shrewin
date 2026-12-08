<?php
// db_connection.php

// Database configuration
$host = 'localhost'; 
$db_name = 'dream1';
$db_user = 'dream1';
$db_pass = 'dream1';

// Create connection
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset('utf8mb4');
?>
