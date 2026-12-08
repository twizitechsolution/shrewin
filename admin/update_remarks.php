<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verify_csrf_token($token)) {
        echo json_encode(["status" => "error", "message" => "Security verification failed."]);
        exit;
    }

    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $remarks = isset($_POST['remarks']) ? trim($_POST['remarks']) : '';

    if ($id <= 0 || empty($remarks)) {
        echo json_encode(["status" => "error", "message" => "Invalid input data."]);
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE your_table SET remarks = ?, status = '4' WHERE id = ?");
        $stmt->execute([$remarks, $id]);
        
        log_activity($pdo, $_SESSION['unohs'], "update_support_remarks", $id, "Added response: " . $remarks);
        
        echo json_encode(["status" => "success", "message" => "Response submitted successfully."]);
    } catch (\Exception $e) {
        error_log("Error in update_remarks.php: " . $e->getMessage());
        echo json_encode(["status" => "error", "message" => "Failed to update response."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>
