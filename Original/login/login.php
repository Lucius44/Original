<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../pages/homepage.php');
    exit();
}

$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Eye Care Portal</title>
    <link rel="stylesheet" href="css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <div class="container">
        <div class="login-form">
            <h2 class="header-title">
                Login <img src="../images/eye-care-logo.png" alt="Clear Optics Logo" class="logo">
            </h2>
            <form action="login_process.php" method="POST">
                <label for="email"><span class="icon">&#128231;</span> Email:</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
                <?php if ($error): ?>
                    <p class="error-message"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>
                <label for="password"><span class="icon">&#128274;</span> Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
                <button type="submit" class="login-btn">Login</button>
            </form>
            <div class="links">
                <a href="forgot_password.php" class="forgot-password">Forgot Password?</a><br>
                <p>Don't have an account? <a href="signup.php" class="create-account">Create Account</a></p>
            </div>
        </div>
    </div>
</body>
</html>
