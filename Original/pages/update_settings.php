<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit;
}

require_once 'database.php';

$user_id = $_SESSION['user_id'];

if (isset($_POST['update_phone'])) {
    $phone = trim($_POST['phone']);
    
    if (!empty($phone)) {
        $cleaned_phone = preg_replace('/[^0-9]/', '', $phone);
        
        if (preg_match('/^(0|63)\d{9,10}$/', $cleaned_phone)) {
            if (strpos($cleaned_phone, '0') === 0) {
                $formatted_phone = '+63' . substr($cleaned_phone, 1);
            } elseif (strpos($cleaned_phone, '63') === 0) {
                $formatted_phone = '+' . $cleaned_phone;
            }
            
            if (strlen($formatted_phone) === 13) {
                $sql = "UPDATE users SET phone = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("si", $formatted_phone, $user_id);
                
                if ($stmt->execute()) {
                    $_SESSION['phone_success'] = "Phone number updated successfully!";
                } else {
                    $_SESSION['phone_error'] = "Error updating phone number.";
                }
                $stmt->close();
            } else {
                $_SESSION['phone_error'] = "Invalid phone number format. Please enter a valid Philippine number (10 digits after +63).";
            }
        } else {
            $_SESSION['phone_error'] = "Please enter a valid Philippine phone number (should start with 0 or 63).";
        }
    } else {
        $_SESSION['phone_error'] = "Phone number cannot be empty.";
    }
    
    header("Location: settings.php");
    exit;
}

if (isset($_POST['update_password'])) {
    $new_password = $_POST['new-password'];
    $confirm_password = $_POST['confirm-password'];
    
    if (empty($new_password) || empty($confirm_password)) {
        $_SESSION['password_error'] = "Please fill in all password fields.";
    } elseif ($new_password !== $confirm_password) {
        $_SESSION['password_error'] = "Passwords do not match.";
    } elseif (strlen($new_password) < 8) {
        $_SESSION['password_error'] = "Password must be at least 8 characters long.";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $hashed_password, $user_id);
        
        if ($stmt->execute()) {
            $_SESSION['password_success'] = "Password updated successfully!";
        } else {
            $_SESSION['password_error'] = "Error updating password.";
        }
        $stmt->close();
    }
    
    header("Location: settings.php");
    exit;
}