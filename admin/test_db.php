<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

header('Content-Type: text/plain');

echo "=== Diagnostic DB Test ===\n";

try {
    echo "Testing PDO Connection...\n";
    if (isset($pdo)) {
        echo "PDO Object exists.\n";
        $stmt = $pdo->query("SELECT DATABASE()");
        $dbName = $stmt->fetchColumn();
        echo "Connected to Database: " . $dbName . "\n";
    } else {
        echo "PDO Object is NOT defined!\n";
    }
} catch (\Exception $e) {
    echo "PDO Connection Test Failed: " . $e->getMessage() . "\n";
}

try {
    echo "\nTesting shonu_subjects Table...\n";
    $stmt = $pdo->query("SELECT COUNT(*) FROM shonu_subjects");
    $count = $stmt->fetchColumn();
    echo "Total users in shonu_subjects: " . $count . "\n";
    
    if ($count > 0) {
        echo "First 3 users:\n";
        $stmt = $pdo->query("SELECT id, mobile, owncode, createdate, status FROM shonu_subjects LIMIT 3");
        while ($row = $stmt->fetch()) {
            print_r($row);
        }
    }
} catch (\Exception $e) {
    echo "shonu_subjects Query Failed: " . $e->getMessage() . "\n";
}

try {
    echo "\nTesting shonu_kaichila Table...\n";
    $stmt = $pdo->query("SELECT COUNT(*) FROM shonu_kaichila");
    $count = $stmt->fetchColumn();
    echo "Total wallets in shonu_kaichila: " . $count . "\n";
} catch (\Exception $e) {
    echo "shonu_kaichila Query Failed: " . $e->getMessage() . "\n";
}

try {
    echo "\nTesting JOIN shonu_subjects and shonu_kaichila...\n";
    $stmt = $pdo->query("SELECT COUNT(*) FROM shonu_subjects JOIN shonu_kaichila ON shonu_subjects.id = shonu_kaichila.balakedara");
    $count = $stmt->fetchColumn();
    echo "Joined records count: " . $count . "\n";
} catch (\Exception $e) {
    echo "JOIN Query Failed: " . $e->getMessage() . "\n";
}

try {
    echo "\nTesting thevani Table...\n";
    $stmt = $pdo->query("SELECT COUNT(*) FROM thevani");
    $count = $stmt->fetchColumn();
    echo "Total records in thevani: " . $count . "\n";
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM thevani WHERE sthiti = '0'");
    echo "Pending deposits (sthiti=0): " . $stmt->fetchColumn() . "\n";
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM thevani WHERE sthiti = '1'");
    echo "Approved deposits (sthiti=1): " . $stmt->fetchColumn() . "\n";
} catch (\Exception $e) {
    echo "thevani Query Failed: " . $e->getMessage() . "\n";
}

try {
    echo "\nTesting khate Table...\n";
    $stmt = $pdo->query("SELECT COUNT(*) FROM khate");
    $count = $stmt->fetchColumn();
    echo "Total records in khate: " . $count . "\n";
} catch (\Exception $e) {
    echo "khate Query Failed: " . $e->getMessage() . "\n";
}
?>
