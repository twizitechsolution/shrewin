<?php
	$conn = mysqli_connect('localhost', 'dream1', 'dream1', 'dream1');
	
	if (!$conn) {
		echo "Error: " . mysqli_connect_error();
		exit();
	}
	
	date_default_timezone_set("Asia/Kolkata"); 
?>