<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit;
}

require_once 'database.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['first_name'];

$sql = "SELECT first_name, last_name, middle_name, email, birth_year, birth_month, birth_day, gender, phone FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

$birthdayDate = DateTime::createFromFormat('!Y-n-j', "{$user['birth_year']}-{$user['birth_month']}-{$user['birth_day']}");
$birthday = $birthdayDate ? $birthdayDate->format('F j, Y') : 'Not specified';

$default_profile_pictures = [
    'male' => '../images/male-default.png',
    'female' => '../images/female-default.png',
];

$profile_avatar_url = $default_profile_pictures[$user['gender']] ?? '../images/genderless.png';

$appointment_history = [];
$sql = "SELECT service, description, date, time, status 
        FROM appointments 
        WHERE user_id = ? AND (status = 'COMPLETED' OR status = 'NO-SHOW')
        ORDER BY date DESC, time DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $appointment_history[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - ClearOptics</title>
    <link rel="stylesheet" href="css/profile.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <div class="logo">
            <a href="homepage.php" class="logo-link">
                <img src="../images/eye-care-logo.png" alt="Clear Optics Logo" class="logo-img">
                <span class="logo-text">ClearOptics</span>
            </a>
        </div>
        <nav>
            <div class="hamburger" onclick="toggleMenu()">
                <div class="line"></div>
                <div class="line"></div>
                <div class="line"></div>
            </div>
            <ul class="nav-links" id="navLinks">
                <li><a href="homepage.php">Home</a></li>
                <li><a href="appointments.php">Book Appointment</a></li>
                <li class="desktop-avatar">
                    <a href="#" onclick="toggleDropdown(event)">
                        <img src="<?php echo $profile_avatar_url; ?>" alt="Profile" class="profile-avatar">
                    </a>
                    <ul class="dropdown-menu" id="dropdownMenu">
                        <li><a href="settings.php">Account Settings</a></li>
                        <li><a href="../login/logout.php">Logout</a></li>
                    </ul>
                </li>
                <li class="mobile-dropdown">
                    <a href="settings.php">Account Settings</a>
                </li>
                <li class="mobile-dropdown">
                    <a href="../login/logout.php">Logout</a>
                </li>
            </ul>
        </nav>
    </header>

    <section id="profile-section">
        <div class="profile-container">
            <h2>Welcome, <?php echo htmlspecialchars($user['first_name']); ?>!</h2>
            <div class="profile-info">
    <p><strong>Name:</strong> 
        <?php 
        $nameParts = [
            htmlspecialchars($user['first_name']),
            (!empty($user['middle_name']) ? htmlspecialchars($user['middle_name']) : null),
            htmlspecialchars($user['last_name'])
        ];
        echo implode(' ', array_filter($nameParts));
        ?>
    </p>
    <p><strong>Birthday:</strong> <?php echo htmlspecialchars($birthday); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Phone number:</strong> <?php echo !empty($user['phone']) ? htmlspecialchars($user['phone']) : 'Not set'; ?></p>
</div>
        </div>
        <div class="appointment-history-container">
            <h2>Your Appointment History</h2>
            <?php if (count($appointment_history) > 0): ?>
                <table class="appointment-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Service</th>
                            <th>Description</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointment_history as $appointment): ?>
                            <tr>
                                <td><?= date('F j, Y', strtotime($appointment['date'])) ?></td>
                                <td><?= date('h:i A', strtotime($appointment['time'])) ?></td>
                                <td><?= htmlspecialchars($appointment['service']) ?></td>
                                <td><?= htmlspecialchars($appointment['description']) ?></td>
                                <td>
                                    <?php if ($appointment['status'] == 'COMPLETED'): ?>
                                        <span class="status-completed">Completed</span>
                                    <?php else: ?>
                                        <span class="status-no-show">No-Show</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-appointments">You don't have any appointment history yet.</div>
            <?php endif; ?>
        </div>
    </section>

    <footer>
        <p>&copy; ClearOptics. All Rights Reserved.</p>
    </footer>
    
    <script>
        function toggleMenu() {
            const navLinks = document.getElementById("navLinks");
            navLinks.classList.toggle("active");
        }

        function toggleDropdown(event) {
            event.preventDefault();
            const dropdownMenu = document.getElementById("dropdownMenu");
            dropdownMenu.classList.toggle("active");
        }

        window.onclick = function(event) {
            if (!event.target.matches('.profile-avatar')) {
                const dropdowns = document.getElementsByClassName("dropdown-menu");
                for (let i = 0; i < dropdowns.length; i++) {
                    const openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('active')) {
                        openDropdown.classList.remove('active');
                    }
                }
            }
        }
    </script>
</body>
</html>