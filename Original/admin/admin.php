<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login/login.php');
    exit();
}

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header('Location: ../pages/homepage.php');
    exit();
}

require_once '../pages/database.php';

// Fetch all appointments for the calendar
$all_appointments = [];
$sql = "SELECT u.first_name, u.last_name, a.service, a.description, a.date, a.time 
        FROM appointments a
        JOIN users u ON a.user_id = u.id
        WHERE a.status NOT IN ('CANCELLED', 'COMPLETED', 'NO-SHOW')
        ORDER BY a.date, a.time";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $all_appointments[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin Dashboard - ClearOptics</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/admin_calendar.css">
    <link href="../pages/css/fullcalendar.css" rel="stylesheet">
</head>
<body>
     <!-- Top Horizontal Navigation -->
     <header class="top-nav">
        <div class="logo-container">
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <img src="../images/eye-care-logo.png" alt="Clear Optics Logo" class="logo">
            <span class="logo-text">ClearOptics</span>
        </div>
        <nav class="top-nav-links">
            <a href="../login/logout.php" class="logout-btn">Logout</a>
        </nav>
    </header>

    <div class="admin-container">
        <!-- Vertical Sidebar Navigation -->
        <aside class="sidebar">
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="#" class="active">Calendar</a></li>
                    <li><a href="users.php">Users</a></li>
                    <li><a href="manage_appointments.php">Manage Appointments</a></li>
                    <li><a href="appointments_history.php">Appointments History</a></li>
                    <li><a href="user_verification.php">User Verification</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="admin-content">
            <div class="calendar-container">
                <div id="calendar"></div>
            </div>
        </main>
    </div>

    <script>
        const allAppointments = <?php echo json_encode($all_appointments); ?>;
        
        // Hamburger menu functionality
        document.addEventListener('DOMContentLoaded', function() {
            const hamburger = document.querySelector('.hamburger');
            const sidebar = document.querySelector('.sidebar');
            
            hamburger.addEventListener('click', function() {
                this.classList.toggle('active');
                sidebar.classList.toggle('active');
            });
        });
    </script>

    <script src="../pages/js/fullcalendar.js"></script>
    <script src="js/admin_calendar.js"></script>
</body>
</html>