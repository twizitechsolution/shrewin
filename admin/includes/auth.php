<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Authenticate session existence
if (empty($_SESSION['unohs'])) {
    header("Location: index.php?msg=unauthorized");
    exit;
}

// Basic Session Hijacking Prevention (User-Agent Bind)
if (isset($_SESSION['user_agent'])) {
    if ($_SESSION['user_agent'] !== ($_SERVER['HTTP_USER_AGENT'] ?? '')) {
        session_unset();
        session_destroy();
        header("Location: index.php?msg=session_expired");
        exit;
    }
} else {
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
}

// Regenerate session id occasionally (e.g. every 15 minutes) to protect session token
if (!isset($_SESSION['last_regeneration'])) {
    $_SESSION['last_regeneration'] = time();
} elseif (time() - $_SESSION['last_regeneration'] > 900) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}
?>
