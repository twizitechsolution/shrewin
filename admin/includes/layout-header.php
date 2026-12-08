<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Define secure access token
if (!defined('SECURE_ACCESS')) {
    define('SECURE_ACCESS', true);
}
// Import db & helpers
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/csrf.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo $page_title ?? 'Admin Dashboard'; ?></title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Icon Fonts -->
    <link rel="stylesheet" href="vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="vendors/font-awesome/css/font-awesome.min.css">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="assets/css/admin.css">
    
    <!-- Core JS in Head (resolves body script timing dependencies) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Chart.js for High-End Data Visualizations -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Inline script to prevent flashing theme
        (function() {
            const theme = localStorage.getItem('admin_theme') || 'dark';
            if (theme === 'light') {
                document.documentElement.classList.add('light-theme-class');
            }
        })();
    </script>
</head>
<body class="<?php echo (isset($_COOKIE['admin_theme']) && $_COOKIE['admin_theme'] === 'light') ? 'light-theme' : ''; ?>">
    <div class="sidebar-overlay" onclick="toggleSidebarMobile()"></div>
    <div class="admin-wrapper">
        <?php include __DIR__ . '/layout-sidebar.php'; ?>
        <div class="main-content">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand px-4 py-3 border-bottom border-secondary border-opacity-10 sticky-top bg-opacity-70 backdrop-blur" style="background-color: var(--bg-obsidian); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); z-index: 1000;">
                <div class="container-fluid p-0">
                    <button class="btn btn-link text-light p-0 me-3 d-lg-none" onclick="toggleSidebarMobile()">
                        <i class="mdi mdi-menu fs-4"></i>
                    </button>
                    <button class="btn btn-link text-light p-0 me-3 d-none d-lg-block" onclick="toggleSidebarCollapse()">
                        <i class="mdi mdi-format-list-bulleted fs-4"></i>
                    </button>
                    
                    <h5 class="m-0 font-outfit text-truncate d-none d-sm-block"><?php echo $page_title ?? 'Dashboard'; ?></h5>
                    
                    <div class="ms-auto d-flex align-items-center">
                        <!-- Theme Toggle Button -->
                        <button class="btn btn-link text-light p-0 me-3" onclick="toggleTheme()" title="Toggle Theme">
                            <i id="theme-toggle-icon" class="mdi mdi-weather-night fs-4"></i>
                        </button>
                        
                        <!-- User Profile Dropdown -->
                        <div class="dropdown">
                            <a class="d-flex align-items-center text-decoration-none dropdown-toggle text-light" href="#" role="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="images/faces/face28.png" alt="admin" class="rounded-circle me-2" style="width: 32px; height: 32px;">
                                <span class="d-none d-md-inline" id="headerAdminName"><?php echo xss_escape($_SESSION['nirvahaka_hesaru'] ?? 'Admin'); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border border-secondary border-opacity-15 bg-dark text-light" aria-labelledby="userMenu">
                                <li><a class="dropdown-item text-light" href="adminpass.php"><i class="mdi mdi-key me-2"></i>Change Password</a></li>
                                <li><hr class="dropdown-divider bg-secondary opacity-25"></li>
                                <li><a class="dropdown-item text-light" href="logout.php"><i class="mdi mdi-logout me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Page Main Content Area -->
            <div class="container-fluid p-4">
