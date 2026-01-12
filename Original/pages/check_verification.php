<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['verified' => false]);
    exit;
}

require_once 'database.php';

$user_id = $_SESSION['user_id'];
$sql = "SELECT verification_status FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

echo json_encode(['verified' => $user['verification_status'] === 'VERIFIED']);
?>