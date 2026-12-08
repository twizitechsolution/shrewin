<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Log activity before destroying session
if (isset($_SESSION['unohs'])) {
    log_activity($pdo, $_SESSION['unohs'], "admin_logout", $_SESSION['unohs'], "Admin logged out");
}

// Unset all session variables
$_SESSION = array();

// Destroy session cookie if exists
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Redirect to login page
header("Location: index.php?msg=logged_out");
exit;
?>