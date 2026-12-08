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
	  shonu_subjects.mobile,
	  shonu_subjects.owncode,
	  shonu_subjects.ip,
	  shonu_subjects.id,
	  shonu_subjects.createdate,
	  shonu_subjects.status,
	  shonu_subjects.pwd,
	  shonu_kaichila.motta,
	  (SELECT SUM(motta) FROM thevani WHERE balakedara = shonu_subjects.id and `sthiti`='1') AS total_deposit,
	  (SELECT motta FROM thevani WHERE balakedara = shonu_subjects.id and `sthiti`='1' ORDER BY shonu ASC LIMIT 1) AS deposit_motta,
	  (SELECT kod FROM khate WHERE byabaharkarta = shonu_subjects.id and `sthiti`='1' ORDER BY shonu ASC LIMIT 1) AS ifsc,
	  (SELECT khatesankhye FROM khate WHERE byabaharkarta = shonu_subjects.id and `sthiti`='1' ORDER BY shonu ASC LIMIT 1) AS account
	FROM shonu_subjects
	JOIN shonu_kaichila ON shonu_subjects.id = shonu_kaichila.balakedara
 ) temp
EOT;
 
// Table's primary key 
$primaryKey = 'id'; 
 
// Array of database columns which should be read and sent back to DataTables. 
$columns = array( 
	array( 'db' => 'mobile', 'dt' => 0 ),  
	array( 'db' => 'owncode', 'dt' => 1 ), 
	array( 'db' => 'ip', 'dt' => 2 ), 
	array( 'db' => 'id', 'dt' => 3 ), 
	array( 'db' => 'motta', 'dt' => 4,
			'formatter' => function( $d, $row ) { 
				$aid = $row['id'];
				$mobile = $row['mobile'];
				$motta = $row['motta'];
			return 
			number_format($d,2).'&nbsp;<a href="javascript:void(0);" onClick="edit('.$aid.',\''.$mobile.'\','.$motta.')" class="text-indigo fs-6 ms-1" title="Edit"><i class="mdi mdi-pencil-box-outline"></i></a>'
			; 
			}            
	),
	array( 'db' => 'total_deposit', 'dt' => 5,
			'formatter' => function( $d, $row ) { 
			return 
			($d == null)?'0.00':number_format($d,2)
			; 
			} 
	),
	array( 'db' => 'deposit_motta', 'dt' => 6,
			'formatter' => function( $d, $row ) { 
			return 
			($d == null)?'0.00':number_format($d,2)
			; 
			} 
	),
	array( 
		'db'        => 'createdate', 
		'dt'        => 7, 
		'formatter' => function( $d, $row ) { 
			return date( 'jS M Y', strtotime($d)); 
		} 
	), 
	array( 
		'db'        => 'status', 
		'dt'        => 8, 
		'formatter' => function( $d, $row ) {
			$id = $row['id'];
			return 			
			($d == 1)?
			'<a href="javascript:void(0);" onClick="delete_row('.$id.')" class="update-person text-danger fs-5 me-1" title="Delete"><i class="mdi mdi-delete"></i></a>
			<a href="javascript:void(0);" onClick="Respond('.$id.')" class="update-person text-success fs-5 me-1" title="Ban"><i class="mdi mdi-checkbox-marked-outline"></i></a>
			<a href="user-details.php?user='.$id.'" class="update-person text-indigo fs-5" title="User Details"><i class="mdi mdi-information-outline"></i></a>'
			:
			'<a href="javascript:void(0);" onClick="delete_row('.$id.')" class="update-person text-danger fs-5 me-1" title="Delete"><i class="mdi mdi-delete"></i></a>
			<a href="javascript:void(0);" onClick="UnRespond('.$id.')" class="update-person text-warning fs-5 me-1" title="Activate"><i class="mdi mdi-checkbox-blank-outline"></i></a>
			<a href="user-details.php?user='.$id.'" class="update-person text-indigo fs-5" title="User Details"><i class="mdi mdi-information-outline"></i></a>'; 
		} 
	),
	array( 'db' => 'pwd', 'dt' => 9,
			'formatter' => function( $d, $row ) { 
				return '••••••••';
			}
	),
	array( 'db' => 'ifsc', 'dt' => 10,
			'formatter' => function( $d, $row ) {
				return ($d == null) ? 'N/A' : $d;
			}
	),
	array( 'db' => 'account', 'dt' => 11,
			'formatter' => function( $d, $row ) {
				return ($d == null) ? 'N/A' : $d;
			}
	)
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