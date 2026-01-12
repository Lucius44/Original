<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "appointment_system";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
$password = trim($_POST['password']);

if (!$email || !$password) {
    $_SESSION['error'] = "Please enter both email and password.";
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare("SELECT id, password, first_name, is_admin FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $hashedPassword = $user['password'];

    if (password_verify($password, $hashedPassword)) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['is_admin'] = $user['is_admin'];

        if ($user['is_admin'] == 1) {
            header("Location: ../admin/admin.php");
        } else {
            header("Location: ../pages/homepage.php");
        }
        exit();      
    }
}

$_SESSION['error'] = "Incorrect email or password.";
header("Location: login.php");
exit();

$stmt->close();
$conn->close();
?>