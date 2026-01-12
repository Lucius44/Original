<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "appointment_system";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$secretKey = '6Lc1bukqAAAAAAz8Rb36pLmzKSeG4BM7kpo-YjgD';
$response = $_POST['g-recaptcha-response'];
$remoteIp = $_SERVER['REMOTE_ADDR'];

$verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
$responseKeys = json_decode(file_get_contents("{$verifyUrl}?secret={$secretKey}&response={$response}&remoteip={$remoteIp}"), true);

if (intval($responseKeys["success"]) !== 1) {
    echo 'reCAPTCHA verification failed. Please try again.';
    exit;
}

$firstName = htmlspecialchars(trim($_POST['first_name']), ENT_QUOTES, 'UTF-8');
$lastName = htmlspecialchars(trim($_POST['last_name']), ENT_QUOTES, 'UTF-8');
$middleName = !empty($_POST['middle_name']) ? htmlspecialchars(trim($_POST['middle_name']), ENT_QUOTES, 'UTF-8') : null;
$email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
$password = password_hash(trim($_POST['password']), PASSWORD_BCRYPT);
$birthYear = intval($_POST['birth_year']);
$birthMonth = intval($_POST['birth_month']);
$birthDay = intval($_POST['birth_day']);
$gender = htmlspecialchars(trim($_POST['gender']), ENT_QUOTES, 'UTF-8');

if (!$firstName || !$lastName || !$email || !$password || !$birthYear || !$birthMonth || !$birthDay || !$gender) {
    echo "Please complete all required fields.";
    exit;
}

if (!$email) {
    echo "Invalid email address.";
    exit;
}

$currentDate = new DateTime();
$birthday = new DateTime("$birthYear-$birthMonth-$birthDay");
$age = $currentDate->diff($birthday)->y;

if ($age < 18) {
    echo "You must be at least 18 years old to sign up.";
    exit;
}

$email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);

if (!$email) {
    echo "Invalid email address.";
    exit;
}

if (!preg_match('/@gmail\.com$/i', $email)) {
    echo "Only Gmail accounts are allowed (e.g., example@gmail.com).";
    exit;
}

$checkEmailStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$checkEmailStmt->bind_param("s", $email);
$checkEmailStmt->execute();
$checkEmailStmt->store_result();
if ($checkEmailStmt->num_rows > 0) {
    echo "This email is already registered. Please use a different email.";
    $checkEmailStmt->close();
    $conn->close();
    exit;
}
$checkEmailStmt->close();

$stmt = $conn->prepare("
    INSERT INTO users (first_name, middle_name, last_name, email, password, birth_year, birth_month, birth_day, gender) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param(
    "sssssiiis",
    $firstName,
    $middleName,
    $lastName,
    $email,
    $password,
    $birthYear,
    $birthMonth,
    $birthDay,
    $gender
);

if ($stmt->execute()) {
    header("Location: login.php");
    exit;
} else {
    error_log("Database Error: " . $stmt->error);
    echo "Something went wrong. Please try again later.";
}

$stmt->close();
$conn->close();
?>
