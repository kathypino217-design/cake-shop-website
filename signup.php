<?php
require "config1.php"; // your DB connection (should have $conn = new mysqli(...))

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO customers (name, email, phone, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $email, $phone, $password);

    if ($stmt->execute()) {
        header("Location: signin.php?signup=success");
        exit;
    } else {
        $error = "Email already exists or registration failed.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sign Up | Cake Shop</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #ffe0ec, #ffc6d9);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .form-container {
        background: white;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        width: 350px;
        text-align: center;
    }
    h2 {
        color: #ff6f91;
        margin-bottom: 10px;
    }
    p {
        color: #777;
        margin-bottom: 20px;
    }
    input {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: 2px solid #ffb6c1;
        border-radius: 10px;
        font-size: 14px;
    }
    button {
        width: 100%;
        padding: 12px;
        border: none;
        background: #ff6f91;
        color: white;
        border-radius: 10px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }
    button:hover {
        background: #ff4b75;
    }
    .link {
        margin-top: 10px;
        font-size: 14px;
    }
    .link a {
        color: #ff6f91;
        text-decoration: none;
    }
    .error {
        color: red;
        font-size: 14px;
    }
</style>
</head>
<body>
    <div class="form-container">
        <h2>🍰 Create Account</h2>
        <p>Join our sweet family today!</p>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Sign Up</button>
        </form>
        <p class="link">Already have an account? <a href="signin.php">Sign In</a></p>
    </div>
</body>
</html>
