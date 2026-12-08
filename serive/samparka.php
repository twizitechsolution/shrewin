<?php
	$conn = mysqli_connect('localhost', 'shreewin-user', '68e70840876a88', 'shreewin-user');
	
	if (!$conn) {
		echo "Error: " . mysqli_connect_error();
		exit();
	}
	
	date_default_timezone_set("Asia/Kolkata"); 
?>