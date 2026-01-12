<?php
session_start();

// Check if admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header('Location: ../login/login.php');
    exit();
}

require_once '../pages/database.php';

// Get pending verifications
$sql = "SELECT id, first_name, last_name, email, verification_document, verification_status, verification_notes 
        FROM users 
        WHERE verification_status IN ('PENDING', 'REJECTED') 
        ORDER BY verification_status DESC";
$result = $conn->query($sql);
$verifications = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $verifications[] = $row;
    }
}

// Handle verification actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && isset($_POST['user_id'])) {
        $user_id = $_POST['user_id'];
        $action = $_POST['action'];
        $notes = $_POST['notes'] ?? '';
        
        $status = ($action === 'approve') ? 'VERIFIED' : 'REJECTED';
        
        $sql = "UPDATE users SET verification_status = ?, verification_notes = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $status, $notes, $user_id);
        
        if ($stmt->execute()) {
            $_SESSION['verification_message'] = "Verification status updated successfully!";
        } else {
            $_SESSION['verification_error'] = "Error updating verification status.";
        }
        $stmt->close();
        
        header("Location: user_verification.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Verification - ClearOptics</title>
    <link rel="stylesheet" href="css/user_verification.css">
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
                    <li><a href="appointments_history.php">Appointments History</a></li>
                    <li><a href="#" class="active">User Verification</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">
            <h1>User Verification</h1>
            
            <?php if (isset($_SESSION['verification_message'])): ?>
                <div class="success-message"><?php echo $_SESSION['verification_message']; unset($_SESSION['verification_message']); ?></div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['verification_error'])): ?>
                <div class="error-message"><?php echo $_SESSION['verification_error']; unset($_SESSION['verification_error']); ?></div>
            <?php endif; ?>
            
            <table class="verification-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Document</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($verifications as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars(ucfirst(strtolower($user['verification_status']))); ?></td>
                        <td>
                            <?php if ($user['verification_document']): ?>
                                <a href="../uploads/verification_docs/<?php echo htmlspecialchars($user['verification_document']); ?>" target="_blank">View Document</a>
                            <?php else: ?>
                                No document
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($user['verification_status'] === 'PENDING'): ?>
                                <form method="POST" class="verification-form">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <textarea name="notes" placeholder="Notes (optional)" class="verification-notes"></textarea>
                                    <button type="submit" name="action" value="approve" class="accept-btn">Approve</button>
                                    <button type="submit" name="action" value="reject" class="reject-btn">Reject</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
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