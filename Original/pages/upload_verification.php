<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit;
}

require_once 'database.php';

$user_id = $_SESSION['user_id'];

if (isset($_POST['submit_verification']) && isset($_FILES['verification_doc'])) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
    $file = $_FILES['verification_doc'];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['verification_error'] = "File upload error. Please try again.";
        header("Location: settings.php");
        exit;
    }
    
    if (!in_array($file['type'], $allowed_types)) {
        $_SESSION['verification_error'] = "Only JPG, PNG, GIF, or PDF files are allowed.";
        header("Location: settings.php");
        exit;
    }
    
    if ($file['size'] > 5 * 1024 * 1024) {
        $_SESSION['verification_error'] = "File size must be less than 5MB.";
        header("Location: settings.php");
        exit;
    }
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = "verification_" . $user_id . "_" . time() . "." . $ext;
    $upload_path = "../uploads/verification_docs/" . $filename;
    
    if (!file_exists("../uploads/verification_docs")) {
        mkdir("../uploads/verification_docs", 0777, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        $sql = "UPDATE users SET verification_status = 'PENDING', verification_document = ?, verification_notes = NULL WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $filename, $user_id);
        
        if ($stmt->execute()) {
            $_SESSION['verification_success'] = "Verification document submitted successfully! Please wait for admin approval.";
        } else {
            $_SESSION['verification_error'] = "Error updating verification status.";
        }
        $stmt->close();
    } else {
        $_SESSION['verification_error'] = "Error uploading file. Please try again.";
    }
}

header("Location: settings.php");
exit;