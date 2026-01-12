<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../pages/homepage.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms and Conditions - Clear Optics</title>
    <link rel="stylesheet" href="css/terms_condition.css">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <nav class="navbar">
        <div class="nav-container">
        <div class="logo-container">
            <img src="../images/eye-care-logo.png" alt="Clear Optics Logo" class="logo">
            <h1>Clear Optics</h1>
        </div>
        </div>
    </nav>
    <div class="container">
        <div class="terms-container">
            <h2>Terms and Conditions</h2>
            <div class="terms-content">
                <p class="effective-date">Effective Date: April 1, 2025</p>
                
                <p>Welcome to the Eye Care Portal, a web application designed for scheduling and managing optometric appointments for Clear Optics in Barangay San Cristobal, Calamba, Laguna. By accessing and using our Portal, you agree to the following terms and conditions. If you do not agree, please refrain from using the Portal.</p>

                <h3>1. User Accounts</h3>
                <p>1.1. Users are required to sign up and provide accurate personal information during the registration process.</p>
                <p>1.2. The Portal reserves the right to suspend or terminate any account if fraudulent or inaccurate information is detected.</p>

                <h3>2. Identity Verification</h3>
                <p>2.1. Users must upload a valid document, ID, or card to verify their identity before being able to book appointments.</p>
                <p>2.2. Uploaded documents will be reviewed by the admin to ensure authenticity. Users will receive notification upon approval or rejection of their verification request.</p>
                <p>2.3. Only verified accounts can schedule and manage appointments through the Portal.</p>

                <h3>3. Data Privacy and Security</h3>
                <p>3.1. The Portal collects, stores, and processes personal and sensitive information in compliance with the Philippine Data Privacy Act of 2012 and other applicable laws.</p>
                <p>3.2. The Portal implements standard security measures to protect user data. However, users acknowledge that no system is entirely secure, and they use the Portal at their own risk.</p>
                <p>3.3. By using the Portal, users consent to the collection and processing of their personal data for purposes directly related to the services provided.</p>

                <h3>4. User Responsibilities</h3>
                <p>4.1. Users must ensure that the information and documents they upload are accurate, valid, and lawful.</p>
                <p>4.2. Users are solely responsible for maintaining the confidentiality of their login credentials.</p>

                <h3>5. Limitation of Liability</h3>
                <p>5.1. The Portal shall not be held liable for any delays, errors, or unauthorized access to user accounts caused by external factors beyond our control.</p>
                <p>5.2. Users agree to hold the Portal harmless from any liability arising from the misuse of personal or sensitive information caused by their own negligence.</p>

                <h3>6. Appointment Policies</h3>
                <p>6.1. Verified users may schedule appointments subject to availability.</p>

                <h3>7. Modifications</h3>
                <p>7.1. The Portal reserves the right to modify these Terms and Conditions at any time. Users will be notified of significant changes via email.</p>

                <h3>8. Governing Law</h3>
                <p>These Terms and Conditions are governed by the laws of the Republic of the Philippines. Any disputes arising from the use of the Portal shall be resolved under Philippine jurisdiction.</p>
            </div>
        </div>
    </div>
</body>
</html>