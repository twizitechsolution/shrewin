<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}

// Automatically enforce CSRF token validation on POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Exempt specific routes if necessary (e.g., API callbacks)
    $exempt_routes = [
        // Add any webhook/api endpoints here if needed
    ];

    $current_page = basename($_SERVER['SCRIPT_NAME']);
    if (!in_array($current_page, $exempt_routes)) {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!verify_csrf_token($token)) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Security Error: CSRF token validation failed.'
            ]);
            exit;
        }
    }
}
?>
