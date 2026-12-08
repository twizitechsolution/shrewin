<?php 
// Secure entry point
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// DB table to use 
$table = <<<EOT
 (		 
	SELECT 
	shonu, 
	balakedara, duravani, ullekha, motta, dharavahi, dinankavannuracisi FROM `thevani` WHERE `sthiti` = '1'
 ) temp
EOT;
 
// Table's primary key 
$primaryKey = 'shonu'; 
 
// Array of database columns which should be read and sent back to DataTables. 
$columns = array( 
	array( 'db' => 'shonu', 'dt' => 0 ),
	array( 'db' => 'balakedara', 'dt' => 1 ),  
	array( 'db' => 'duravani', 'dt' => 2 ), 
	array( 'db' => 'ullekha', 'dt' => 3 ), 
	array( 'db' => 'motta', 'dt' => 4,
			'formatter' => function( $d, $row ) { 
				return number_format($d, 2);
			} 
	), 
	array( 'db' => 'dharavahi', 'dt' => 5 ), 
	array( 'db' => 'dinankavannuracisi', 'dt' => 6 )
); 
 
// Include SQL query processing class 
require_once __DIR__ . '/ssp_without_quote_table.php'; 
 
// Database connection details dynamically mapped from central config
$dbDetails = array( 
	'host' => PDO_DB_SERVER, 
	'user' => PDO_DB_USERNAME, 
	'pass' => PDO_DB_PASSWORD, 
	'db'   => PDO_DB_NAME 
);

// Output data as json format 
echo json_encode( 
	SSP::simple( $_GET, $dbDetails, $table, $primaryKey, $columns ) 
);
?>