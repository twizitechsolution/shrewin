<?php 
// Set timezone to UTC
date_default_timezone_set('UTC');

include("serive/samparka.php");
include("nayakaphalitansa_mulaka_unohs_zehn.php");

// Current UTC date
$today = date('Ymd');
$timestamp = date('Y-m-d H:i:s');

// Calculate seconds since midnight UTC
$midnightUTC = gmmktime(0, 0, 0);
$secondsSinceMidnight = time() - $midnightUTC;

// 1-minute period number
$periodNumber = floor($secondsSinceMidnight / 30) + 1;

// Final period ID format: YYYYMMDD + 10101 + 4-digit padded period number
$periodId = $today . "10005" . str_pad($periodNumber, 4, '0', STR_PAD_LEFT);

// Get last period from DB
$result = mysqli_query($conn, "SELECT atadaaidi FROM `gelluonduhogu_zehn` ORDER BY kramasankhye DESC LIMIT 1");
$last = mysqli_fetch_array($result);

// If no record or it's a new day, reset the table
if (!$last || substr($last['atadaaidi'], 0, 8) !== $today) {
    mysqli_query($conn, "TRUNCATE TABLE `gelluonduhogu_zehn`");
}

// Insert the new period record
mysqli_query($conn, "INSERT INTO `gelluonduhogu_zehn` (`atadaaidi`, `dinankavannuracisi`) VALUES ('$periodId', '$timestamp')");

$safa_shonu = mysqli_query($conn, "UPDATE hastacalita_phalitansa_zehn SET sthiti='0'");

// Optional cleanup
mysqli_query($conn, "DELETE FROM gelluonduhogu_zehn_zehn");
?>
