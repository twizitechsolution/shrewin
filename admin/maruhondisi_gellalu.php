<?php
// Unified Game Controller Entry Point
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include("conn.php");
    $sqla = mysqli_query($conn, "UPDATE hastacalita_phalitansa SET sthiti='0'");
    echo "Reset";
    exit;
}

$page_title = 'Unified Game Outcome Controller';

define('SECURE_ACCESS', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// Include Header
include __DIR__ . '/includes/layout-header.php';

// Include Unified Controller Page
include __DIR__ . '/pages/game_controller.php';

// Include Footer
include __DIR__ . '/includes/layout-footer.php';
?>
