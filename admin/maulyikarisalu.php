<?php 
define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $adid = trim($_POST['username'] ?? '');
    $psad = trim($_POST['password'] ?? '');

    if (empty($adid) || empty($psad)) {
        echo json_encode(["status" => "error", "message" => "Username and password are required."]);
        exit;
    }

    try {
        // Query admin by username safely using prepared PDO
        $stmt = $pdo->prepare("SELECT * FROM `nirvahaka_shonu` WHERE `nirvahaka_hesaru` = ? AND `sthiti` = '1'");
        $stmt->execute([$adid]);
        $user = $stmt->fetch();

        if ($user) {
            $password_valid = false;
            $needs_rehash = false;
            $stored_hash = $user['guptapada'];

            // 1. Verify using bcrypt (starts with $2y$)
            if (strpos($stored_hash, '$2y$') === 0) {
                if (password_verify($psad, $stored_hash)) {
                    $password_valid = true;
                    // Check if bcrypt cost or algorithm needs updating
                    if (password_needs_rehash($stored_hash, PASSWORD_BCRYPT)) {
                        $needs_rehash = true;
                    }
                }
            } 
            // 2. Backward compatibility: Verify using MD5
            else {
                if (md5($psad) === $stored_hash) {
                    $password_valid = true;
                    $needs_rehash = true;
                }
            }

            if ($password_valid) {
                // Auto-rehash password to bcrypt if needed
                if ($needs_rehash) {
                    $new_hash = password_hash($psad, PASSWORD_BCRYPT);
                    $stmt_update = $pdo->prepare("UPDATE `nirvahaka_shonu` SET `guptapada` = ? WHERE `unohs` = ?");
                    $stmt_update->execute([$new_hash, $user['unohs']]);
                }

                // Setup secure admin session
                $_SESSION['unohs'] = $user['unohs'];
                $_SESSION['nirvahaka_hesaru'] = $user['nirvahaka_hesaru'];
                $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
                $_SESSION['last_regeneration'] = time();

                // Log login activity
                log_activity($pdo, $user['unohs'], "admin_login", $user['unohs'], "Admin logged in successfully");

                echo json_encode([
                    "status" => "success",
                    "message" => "Login successful",
                    "user" => [
                        "unohs" => $user['unohs'],
                        "nirvahaka_hesaru" => $user['nirvahaka_hesaru']
                    ]
                ]);
            } else {
                echo json_encode(["status" => "error", "message" => "Invalid username or password."]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid username or password."]);
        }
    } catch (\Exception $e) {
        error_log("Login error: " . $e->getMessage());
        echo json_encode(["status" => "error", "message" => "A security database error occurred."]);
    }
    exit;
}
?>
