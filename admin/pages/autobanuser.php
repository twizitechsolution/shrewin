<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}
?>
<div class="row g-4 mb-4">
    <div class="col-lg-8 mx-auto">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4 text-center text-indigo">Duplicate IP Auto-Ban Checker</h5>
            
            <div class="alert alert-secondary border-0 text-center mb-4" style="background-color: rgba(255, 255, 255, 0.05); color: #9ca3af;">
                Scanning subjects for duplicate IP registrations...
            </div>

            <div id="results-area">
                <?php
                try {
                    // Query to find duplicate IPs, ignoring empty/null/localhost values
                    $stmt_dup = $pdo->query("
                        SELECT ishonup 
                        FROM shonu_subjects 
                        WHERE ishonup IS NOT NULL 
                          AND ishonup != '' 
                          AND ishonup != '127.0.0.1' 
                          AND ishonup != 'localhost'
                        GROUP BY ishonup 
                        HAVING COUNT(ishonup) > 1
                    ");
                    
                    $duplicate_found = false;

                    while ($row = $stmt_dup->fetch()) {
                        $duplicate_found = true;
                        $duplicateIP = $row['ishonup'];

                        // Fetch user IDs with this IP
                        $stmt_ids = $pdo->prepare("SELECT id, mobile FROM shonu_subjects WHERE ishonup = ?");
                        $stmt_ids->execute([$duplicateIP]);
                        $users = $stmt_ids->fetchAll();

                        // Perform update to status = 0 (banned)
                        $stmt_ban = $pdo->prepare("UPDATE shonu_subjects SET status = 0 WHERE ishonup = ?");
                        $stmt_ban->execute([$duplicateIP]);
                        
                        log_activity($pdo, $_SESSION['unohs'], "ip_autoban", null, "Auto-banned duplicate IP: $duplicateIP");
                        ?>
                        <div class="card bg-dark border-danger border-opacity-30 mb-3 p-3 text-light">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-danger">Duplicate IP Detected</span>
                                <span class="font-monospace text-indigo fw-bold"><?php echo xss_escape($duplicateIP); ?></span>
                            </div>
                            <p class="small text-muted mb-1">Impacted Player Accounts (Automatically Banned):</p>
                            <ul class="mb-0 text-warning font-monospace small">
                                <?php foreach ($users as $user): ?>
                                    <li>User ID: <?php echo intval($user['id']); ?> - Phone: <?php echo xss_escape($user['mobile']); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php
                    }

                    if ($duplicate_found) {
                        echo "<div class='alert alert-success border-0 text-center mt-3'>Duplicate IP scan completed. Active players with identical IPs have been banned.</div>";
                    } else {
                        echo "<div class='text-center text-success my-4'><i class='mdi mdi-shield-check fs-2 d-block mb-2'></i>No duplicate IP registrations found. All registrations are clean.</div>";
                    }

                } catch (\Exception $e) {
                    error_log("Error in duplicate IP scanner: " . $e->getMessage());
                    echo "<div class='alert alert-danger border-0 text-center'>Database transaction scanning error.</div>";
                }
                ?>
            </div>
        </div>
    </div>
</div>
