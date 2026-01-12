<?php
session_start();
require_once '../pages/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login/login.php');
    exit();
}

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header('Location: ../pages/homepage.php');
    exit();
}

// Fetch completed appointments (only COMPLETED status)
$completed_appointments = [];
$sql = "SELECT a.id, u.first_name, u.last_name, a.service, a.description, a.date, a.time 
        FROM appointments a
        JOIN users u ON a.user_id = u.id
        WHERE a.status = 'COMPLETED'
        ORDER BY a.date DESC, a.time DESC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $completed_appointments[] = $row;
    }
}

// Fetch no-show appointments (only NO-SHOW status)
$no_show_appointments = [];
$sql = "SELECT a.id, u.first_name, u.last_name, a.service, a.description, a.date, a.time 
        FROM appointments a
        JOIN users u ON a.user_id = u.id
        WHERE a.status = 'NO-SHOW'
        ORDER BY a.date DESC, a.time DESC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $no_show_appointments[] = $row;
    }
}

// Fetch cancelled appointments that were previously accepted (have cancellation reason)
$cancelled_appointments = [];
$sql = "SELECT a.id, u.first_name, u.last_name, a.service, a.cancellation_reason as reason, 
               a.date, a.time
        FROM appointments a
        JOIN users u ON a.user_id = u.id
        WHERE a.status = 'CANCELLED'
        AND a.cancellation_reason IS NOT NULL
        AND a.cancellation_reason != ''
        ORDER BY a.date DESC, a.time DESC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $cancelled_appointments[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments History - ClearOptics</title>
    <link rel="stylesheet" href="css/appointments_history.css">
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
                    <li><a href="admin.php">Calendar</a></li>
                    <li><a href="users.php">Users</a></li>
                    <li><a href="manage_appointments.php">Manage Appointments</a></li>
                    <li><a href="#" class="active">Appointments History</a></li>
                    <li><a href="user_verification.php">User Verification</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="admin-content">
            <h1>Appointments History</h1>
            
            <!-- Completed Appointments Section -->
            <div class="appointments-section">
                <h2>Completed Appointments</h2>
                <?php if (count($completed_appointments) > 0): ?>
                <table class="appointments-table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($completed_appointments as $appt): ?>
                        <tr>
                            <td><?= htmlspecialchars($appt['first_name'] . ' ' . $appt['last_name']) ?></td>
                            <td><?= htmlspecialchars($appt['service']) ?></td>
                            <td><?= date('F j, Y', strtotime($appt['date'])) ?></td>
                            <td><?= date('h:i A', strtotime($appt['time'])) ?></td>
                            <td><?= htmlspecialchars($appt['description']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="no-appointments">No completed appointments</div>
                <?php endif; ?>
            </div>
            
            <!-- No-Show Appointments Section -->
            <div class="appointments-section">
                <h2>No-Show Appointments</h2>
                <?php if (count($no_show_appointments) > 0): ?>
                <table class="appointments-table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($no_show_appointments as $appt): ?>
                        <tr>
                            <td><?= htmlspecialchars($appt['first_name'] . ' ' . $appt['last_name']) ?></td>
                            <td><?= htmlspecialchars($appt['service']) ?></td>
                            <td><?= date('F j, Y', strtotime($appt['date'])) ?></td>
                            <td><?= date('h:i A', strtotime($appt['time'])) ?></td>
                            <td><?= htmlspecialchars($appt['description']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="no-appointments">No no-show appointments</div>
                <?php endif; ?>
            </div>
            
            <!-- Cancelled Appointments Section (After Acceptance Only) -->
            <div class="appointments-section">
                <h2>Cancelled Appointments</h2>
                <?php if (count($cancelled_appointments) > 0): ?>
                <table class="appointments-table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Reason for Cancellation</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cancelled_appointments as $appt): ?>
                        <tr>
                            <td><?= htmlspecialchars($appt['first_name'] . ' ' . $appt['last_name']) ?></td>
                            <td><?= htmlspecialchars($appt['service']) ?></td>
                            <td><?= date('F j, Y', strtotime($appt['date'])) ?></td>
                            <td><?= date('h:i A', strtotime($appt['time'])) ?></td>
                            <td class="cancelled-reason"><?= htmlspecialchars($appt['reason']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="no-appointments">No cancelled appointments</div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script> 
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

</body>
</html>