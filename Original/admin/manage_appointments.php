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

// Fetch pending appointments
$pending_appointments = [];
$sql = "SELECT a.id, u.first_name, u.last_name, a.service, a.description, a.date, a.time 
        FROM appointments a
        JOIN users u ON a.user_id = u.id
        WHERE a.status = 'PENDING'
        ORDER BY a.date, a.time";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $pending_appointments[] = $row;
    }
}

// Fetch ongoing appointments
$ongoing_appointments = [];
$sql = "SELECT a.id, u.first_name, u.last_name, a.service, a.description, a.date, a.time 
        FROM appointments a
        JOIN users u ON a.user_id = u.id
        WHERE a.status = 'ONGOING'
        ORDER BY a.date, a.time";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $ongoing_appointments[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments - ClearOptics</title>
    <link rel="stylesheet" href="css/manage_appointments.css">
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
                    <li><a href="#" class="active">Manage Appointments</a></li>
                    <li><a href="appointments_history.php">Appointments History</a></li>
                    <li><a href="user_verification.php">User Verification</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="admin-content">
            <h1>Manage Appointments</h1>
            
            <!-- Pending Appointments Section -->
            <div class="appointments-section">
                <h2>Pending Appointments</h2>
                <?php if (count($pending_appointments) > 0): ?>
                <table class="appointments-table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending_appointments as $appt): ?>
                        <tr>
                            <td><?= htmlspecialchars($appt['first_name'] . ' ' . $appt['last_name']) ?></td>
                            <td><?= htmlspecialchars($appt['service']) ?></td>
                            <td><?= date('F j, Y', strtotime($appt['date'])) ?></td>
                            <td><?= date('h:i A', strtotime($appt['time'])) ?></td>
                            <td><?= htmlspecialchars($appt['description']) ?></td>
                            <td>
                                <button class="accept-btn" data-id="<?= $appt['id'] ?>">Accept</button>
                                <button class="reject-btn" data-id="<?= $appt['id'] ?>">Reject</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="no-appointments">No pending appointments</div>
                <?php endif; ?>
            </div>
            
            <!-- Ongoing Appointments Section -->
            <div class="appointments-section">
                <h2>Ongoing Appointments</h2>
                <?php if (count($ongoing_appointments) > 0): ?>
                <table class="appointments-table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ongoing_appointments as $appt): ?>
                        <tr>
                            <td><?= htmlspecialchars($appt['first_name'] . ' ' . $appt['last_name']) ?></td>
                            <td><?= htmlspecialchars($appt['service']) ?></td>
                            <td><?= date('F j, Y', strtotime($appt['date'])) ?></td>
                            <td><?= date('h:i A', strtotime($appt['time'])) ?></td>
                            <td><?= htmlspecialchars($appt['description']) ?></td>
                            <td>
                                <button class="attended-btn" data-id="<?= $appt['id'] ?>">Attended</button>
                                <button class="no-show-btn" data-id="<?= $appt['id'] ?>">No-Show</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="no-appointments">No ongoing appointments</div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        // Handle Pending Appointments actions
        document.querySelectorAll('.accept-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                updateAppointmentStatus(this.dataset.id, 'ONGOING');
            });
        });
        
        document.querySelectorAll('.reject-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                updateAppointmentStatus(this.dataset.id, 'CANCELLED');
            });
        });
        
        // Handle Ongoing Appointments actions
        document.querySelectorAll('.attended-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                updateAppointmentStatus(this.dataset.id, 'COMPLETED');
            });
        });
        
        document.querySelectorAll('.no-show-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                updateAppointmentStatus(this.dataset.id, 'NO-SHOW');
            });
        });
        
        function updateAppointmentStatus(id, status) {
            fetch('update_appointment_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    id: id,
                    status: status
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + data.error);
                }
            });
        }
    </script>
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