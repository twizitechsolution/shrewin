<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['unohs'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Drim1 Admin - Login</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        :root {
            --bg-obsidian: #090d16;
            --bg-card: rgba(17, 24, 30, 0.75);
            --border-glass: rgba(255, 255, 255, 0.08);
            --accent-indigo: #6366f1;
            --accent-indigo-hover: #4f46e5;
            --text-primary: #f3f4f6;
            --text-muted: #9ca3af;
        }

        body {
            background-color: var(--bg-obsidian);
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        /* Abstract Background Glows */
        .glow-orb {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.15;
            z-index: 0;
        }
        .orb-1 {
            top: -50px;
            left: -50px;
            background-color: var(--accent-indigo);
        }
        .orb-2 {
            bottom: -50px;
            right: -50px;
            background-color: #ec4899;
        }

        .login-card {
            background: var(--bg-card);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-glass);
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 10px 40px 0 rgba(0, 0, 0, 0.4);
            width: 100%;
            max-width: 420px;
            z-index: 10;
        }

        .form-control-glass {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-glass);
            color: var(--text-primary);
            border-radius: 8px;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }

        .form-control-glass:focus {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--accent-indigo);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
            color: var(--text-primary);
            outline: none;
        }

        .form-control-glass::placeholder {
            color: var(--text-muted);
            opacity: 0.5;
        }

        .btn-indigo {
            background-color: var(--accent-indigo);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 12px;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        .btn-indigo:hover {
            background-color: var(--accent-indigo-hover);
        }

        .btn-indigo:active {
            transform: scale(0.98);
        }

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.875rem;
            display: none;
            margin-top: 1rem;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>

    <div class="login-card">
        <div class="text-center mb-4">
            <h2 class="font-outfit fw-bold tracking-wide" style="color: var(--accent-indigo);">Drim1</h2>
            <p class="text-muted small m-0">Admin Portal Authentication</p>
        </div>
        
        <form id="loginForm">
            <div class="mb-3">
                <label for="username" class="form-label text-muted small fw-semibold">USERNAME</label>
                <input type="text" class="form-control form-control-glass" id="username" name="username" required placeholder="Enter admin username">
            </div>
            
            <div class="mb-4">
                <label for="password" class="form-label text-muted small fw-semibold">PASSWORD</label>
                <input type="password" class="form-control form-control-glass" id="password" name="password" required placeholder="Enter security password">
            </div>
            
            <button type="submit" class="btn btn-indigo w-100 d-flex align-items-center justify-content-center gap-2">
                <span>Login</span>
                <i class="fa fa-arrow-right"></i>
            </button>
        </form>

        <div class="error-message" id="errorMessage"></div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#loginForm").submit(function (e) {
                e.preventDefault();

                var username = $("#username").val().trim();
                var password = $("#password").val().trim();
                var btn = $(this).find('button[type="submit"]');

                if (username === "" || password === "") {
                    $("#errorMessage").text("Username and password are required.").fadeIn();
                    return;
                }

                // Show loading state
                btn.prop('disabled', true).html('<span>Authenticating...</span> <i class="fa fa-spinner fa-spin"></i>');
                $("#errorMessage").fadeOut();

                $.ajax({
                    type: "POST",
                    url: "maulyikarisalu.php",
                    data: { username: username, password: password },
                    dataType: "json",
                    success: function (response) {
                        if (response.status === "success") {
                            localStorage.setItem("user", JSON.stringify(response.user));
                            window.location.href = "dashboard.php";
                        } else {
                            btn.prop('disabled', false).html('<span>Login</span> <i class="fa fa-arrow-right"></i>');
                            $("#errorMessage").text(response.message).fadeIn();
                        }
                    },
                    error: function () {
                        btn.prop('disabled', false).html('<span>Login</span> <i class="fa fa-arrow-right"></i>');
                        $("#errorMessage").text("Server error. Please verify configuration or try again.").fadeIn();
                    }
                });
            });
        });
    </script>
</body>
</html>
