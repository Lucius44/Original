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

// Fetch all users
$users = [];
$sql = "SELECT id, first_name, last_name, email, gender, created_at, is_admin FROM users ORDER BY created_at DESC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - ClearOptics</title>
    <link rel="stylesheet" href="css/users.css">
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
                    <li><a href="#" class="active">Users</a></li>
                    <li><a href="manage_appointments.php">Manage Appointments</a></li>
                    <li><a href="appointments_history.php">Appointments History</a></li>
                    <li><a href="user_verification.php">User Verification</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="admin-content">
            <section class="users-list">
                <h2>Users</h2>
                <div class="search-container">
                    <input type="text" id="searchInput" placeholder="Search users...">
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Gender</th>
                                <th>Joined</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['id']) ?></td>
                                <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= ucfirst(str_replace('_', ' ', $user['gender'])) ?></td>
                                <td><?= date('M j, Y', strtotime($user['created_at'])) ?></td>
                                <td><?= $user['is_admin'] ? 'Admin' : 'User' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script>
        // Simple search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchValue) ? '' : 'none';
            });
        });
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