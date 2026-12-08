<?php
// Set timezone
date_default_timezone_set('Asia/Kolkata');

// Get current minute and hour
$minute = (int)date('i');
$hour = (int)date('H');

// Determine base URL dynamically
if (!empty(getenv('CRON_BASE_URL'))) {
    $baseUrl = rtrim(getenv('CRON_BASE_URL'), '/');
} elseif (isset($_SERVER['HTTP_HOST'])) {
    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $subDir = (strpos($_SERVER['REQUEST_URI'], '/drim1s') !== false) ? '/drim1s' : '';
    $baseUrl = $protocol . "://" . $host . $subDir;
} else {
    // Fallback for CLI
    $baseUrl = "http://127.0.0.1:8000";
}

// Define cron job sets
$cronJobs = [
    // Every 30s / 1 minute (30S & 1M Games)
    [
        "$baseUrl/niyamitakelasa30sec.php",
        "$baseUrl/niyamitakelasa.php",
        "$baseUrl/niyamitakelasa_kemuru.php",
        "$baseUrl/niyamitakelasa_aidudi.php",
        "$baseUrl/ktrx.php",
        "$baseUrl/niyamitakelasa_moto.php"
    ],

    // Every 3 minutes (3M Games)
    ($minute % 3 === 0) ? [
        "$baseUrl/niyamitakelasa_drei.php",
        "$baseUrl/niyamitakelasa_kemuru_drei.php",
        "$baseUrl/niyamitakelasa_aidudi_drei.php",
        "$baseUrl/ktrx3.php"
    ] : [],

    // Every 5 minutes (5M Games)
    ($minute % 5 === 0) ? [
        "$baseUrl/niyamitakelasa_funf.php",
        "$baseUrl/niyamitakelasa_kemuru_funf.php",
        "$baseUrl/niyamitakelasa_aidudi_funf.php",
        "$baseUrl/ktrx5.php"
    ] : [],

    // Every 10 minutes (10M Games)
    ($minute % 10 === 0) ? [
        "$baseUrl/niyamitakelasa_zehn.php",
        "$baseUrl/niyamitakelasa_kemuru_zehn.php",
        "$baseUrl/niyamitakelasa_aidudi_zehn.php",
        "$baseUrl/ktrx10.php"
    ] : [],

    // Daily at 00:00 (Salary distribution cron)
    ($hour === 0 && $minute === 0) ? [
        "$baseUrl/atcron.php"
    ] : []
];

// Function to trigger a URL
function callUrl($url) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_USERAGENT => 'CronBot/2.0'
    ]);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    return ['url' => $url, 'code' => $code, 'error' => $err];
}

$results = [];
// Run all scheduled jobs
foreach ($cronJobs as $urls) {
    foreach ($urls as $url) {
        $results[] = callUrl($url);
    }
}

// Log execution to file for audit tracking
$logEntry = date('Y-m-d H:i:s') . " - Executed " . count($results) . " cron tasks. Base: $baseUrl\n";
file_put_contents(__DIR__ . '/cronmaster.log', $logEntry, FILE_APPEND);

header('Content-Type: application/json');
echo json_encode([
    'status' => 'success',
    'timestamp' => date('Y-m-d H:i:s'),
    'minute' => $minute,
    'hour' => $hour,
    'baseUrl' => $baseUrl,
    'executedCount' => count($results),
    'results' => $results
], JSON_PRETTY_PRINT);
