<?php
session_start();
require "config1.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM customers WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $customer = $result->fetch_assoc();

    if ($customer && password_verify($password, $customer["password"])) {
        $_SESSION["customer_id"] = $customer["id"];
        $_SESSION["customer_name"] = $customer["name"];
        header("Location: user_page.php"); // Redirect after successful login
        exit;
    } else {
        $error = "Invalid email or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sign In | Cake Shop</title>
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
        <h2>🎂 Welcome Back</h2>
        <p>Sign in to continue ordering!</p>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Sign In</button>
        </form>
        <p class="link">Don’t have an account? <a href="signup.php">Sign Up</a></p>
    </div>
</body>
</html>
