<?php
require_once 'database.php';

$date = $_GET['date'] ?? '';
$time = $_GET['time'] ?? '';

if (!empty($date) && empty($time)) {
    $sql = "SELECT COUNT(*) as count FROM appointments 
            WHERE date = ? AND status NOT IN ('CANCELLED', 'COMPLETED', 'NO-SHOW')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    echo json_encode(['count' => $row['count']]);
    exit;
}

if (!empty($date) && !empty($time)) {
    $sql = "SELECT COUNT(*) as count FROM appointments 
            WHERE date = ? AND time = ? AND status NOT IN ('CANCELLED', 'COMPLETED', 'NO-SHOW')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $date, $time);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    echo json_encode(['available' => $row['count'] === 0]);
    exit;
}

echo json_encode(['error' => 'Invalid parameters']);
?>