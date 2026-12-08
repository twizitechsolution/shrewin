<?php 
	// Database connection info 
	$dbDetails = array( 
		'host' => 'localhost', 
		'user' => 'dream1', 
		'pass' => 'dream1', 
		'db'   => 'dream1' 
	); 
	 
	// DB table to use 
	$table = <<<EOT
	 (
		SELECT
		  bajikattuttate_trx3.byabaharkarta,
		  bajikattuttate_trx3.ojana,
		  bajikattuttate_trx3.ketebida,
		  (SELECT mobile FROM shonu_subjects WHERE id = bajikattuttate_trx3.byabaharkarta) AS mobile,
		  (SELECT motta FROM shonu_kaichila WHERE balakedara = bajikattuttate_trx3.byabaharkarta) AS balance
		FROM bajikattuttate_trx3
		WHERE bajikattuttate_trx3.kalaparichaya = (SELECT atadaaidi FROM gelluonduhogu_trx3 ORDER BY gelluonduhogu_trx3.kramasankhye DESC LIMIT 1)
	 ) temp
	EOT;	
	 
	// Table's primary key 
	$primaryKey = 'byabaharkarta'; 
	 
	$columns = array( 
		array( 'db' => 'byabaharkarta', 'dt' => 0 ),  
		array( 'db' => 'ojana', 'dt' => 1,
				'formatter' => function( $d, $row ) { 
				return 
				($d == 10)?'Red':(($d == 11)?'Green':(($d == 12)?'Violet':(($d == 13)?'Big':(($d == 14)?'Small':$d))))
				; 
				}  		
		), 
		array( 'db' => 'ketebida', 'dt' => 2),
		array( 'db' => 'mobile', 'dt' => 3 ),
		array( 'db' => 'balance', 'dt' => 4 )
	); 
	 
	require 'ssp_without_quote_table.php'; 
	 
	echo json_encode( 
		SSP::simple( $_GET, $dbDetails, $table, $primaryKey, $columns ) 
	);
?>
