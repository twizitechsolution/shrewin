<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}

/**
 * Return float-safe typecast representation of a currency/numeric string
 */
function safe_amount($value): float {
    return is_numeric($value) ? (float)$value : 0.00;
}

/**
 * Return formatted currency with custom decimal count, safe from nulls
 */
function money_format_safe($value, int $decimals = 2): string {
    return number_format(safe_amount($value), $decimals);
}

/**
 * Escape variables for safe HTML printing (XSS Protection)
 */
function xss_escape(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF Token and store in session
 */
function generate_csrf_token(): string {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF Token from POST request
 */
function verify_csrf_token(?string $token): bool {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Redirect safely
 */
function redirect_to(string $location): void {
    header("Location: " . $location);
    exit;
}

/**
 * Audit log helper
 */
function log_activity(PDO $pdo, int $admin_id, string $action, ?int $target_id = null, ?string $details = null): bool {
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $stmt = $pdo->prepare("INSERT INTO admin_activity_logs (admin_id, action_type, target_id, details, ip_address, user_agent, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        return $stmt->execute([$admin_id, $action, $target_id, $details, $ip, $ua]);
    } catch (\Exception $e) {
        error_log("Failed to insert activity log: " . $e->getMessage());
        return false;
    }
}
?>
