<?php 
include "../../conn.php";
include "../../functions2.php";

header('Content-Type: application/json');

// Fetch maintenance status
$sesquery = "SELECT status, message FROM maintenance WHERE id = 1";
$sesresult = $conn->query($sesquery);

$response = [
    "status" => "inactive",
    "message" => ""
];

if ($sesresult && mysqli_num_rows($sesresult) > 0) {
    $row = mysqli_fetch_assoc($sesresult);
    $response["status"] = $row["status"];
    $response["message"] = $row["message"];
}

// Output as JSON
echo json_encode($response);
?>
