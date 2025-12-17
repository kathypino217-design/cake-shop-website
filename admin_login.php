<?php
session_start();
require 'config1.php'; // ✅ database connection

// If admin is already logged in, redirect to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: adminS.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Fetch admin account from DB
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    // Check if admin exists and password matches
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: adminS.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign In</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #ffd6e8, #ffe6f2);
            font-family: 'Poppins', sans-serif;
        }
        .login-container {
            max-width: 420px;
            margin: 100px auto;
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(255, 182, 193, 0.5);
        }
        .login-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #d63384;
            font-weight: 700;
        }
        .form-label {
            color: #d63384;
            font-weight: 500;
        }
        .form-control {
            border: 1.5px solid #f8bbd0;
            border-radius: 10px;
        }
        .form-control:focus {
            border-color: #d63384;
            box-shadow: 0 0 5px rgba(214, 51, 132, 0.3);
        }
        .btn-login {
            width: 100%;
            background: #ff69b4;
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background: #e75480;
        }
        .alert {
            border-radius: 10px;
        }
        .cake-icon {
            text-align: center;
            font-size: 50px;
            color: #ff69b4;
            margin-bottom: 15px;
        }
        .footer-text {
            text-align: center;
            color: #999;
            margin-top: 15px;
            font-size: 13px;
        }
        a.back-link {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #d63384;
            text-decoration: none;
            font-weight: 500;
        }
        a.back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="cake-icon">🎂</div>
        <h2>Admin Login</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn-login" type="submit">Sign In</button>
        </form>
        <a href="cake shop.php" class="back-link">← Back to Home</a>
        <p class="footer-text">© 2025 Waweng’s Deli Blends</p>
    </div>
</body>
</html>
