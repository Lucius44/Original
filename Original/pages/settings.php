<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit;
}

require_once 'database.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['first_name'];

$sql = "SELECT first_name, last_name, email, birth_year, birth_month, birth_day, gender, 
               verification_status, verification_notes 
        FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

$user['verification_status'] = $user['verification_status'] ?? 'UNVERIFIED';
$user['verification_notes'] = $user['verification_notes'] ?? '';

$default_profile_pictures = [
    'male' => '../images/male-default.png',
    'female' => '../images/female-default.png',
];

$profile_avatar_url = $default_profile_pictures[$user['gender']] ?? '../images/genderless.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - ClearOptics</title>
    <link rel="stylesheet" href="css/settings.css">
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
                        <li><a href="profile.php">Profile</a></li>
                        <li><a href="../login/logout.php">Logout</a></li>
                    </ul>
                </li>
                <li class="mobile-dropdown">
                    <a href="profile.php">Profile</a>
                </li>
                <li class="mobile-dropdown">
                    <a href="../login/logout.php">Logout</a>
                </li>
            </ul>
        </nav>
    </header>

    <section id="settings-section">
        <div class="settings-container">
            <h2>Account Settings</h2>
            <div class="settings-form">
                <div class="form-section">
                    <h3>Phone Number</h3>
                    <?php if (isset($_SESSION['phone_error'])): ?>
                    <div class="error-message"><?php echo $_SESSION['phone_error']; unset($_SESSION['phone_error']); ?></div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['phone_success'])): ?>
                    <div class="success-message"><?php echo $_SESSION['phone_success']; unset($_SESSION['phone_success']); ?></div>
                    <?php endif; ?>
                    <form action="update_settings.php" method="POST">
                        <div class="form-group">
                            <label for="phone">Add/Change Phone Number:</label>
                            <input type="tel" id="phone" name="phone" placeholder="Enter your number" pattern="(0|\+63)\d{9,10}" title="Please enter a valid Philippine phone number (e.g. 09171234567 or +639171234567)">
                            <small class="form-text">Use acceptable phone numbers (e.g. 09171234567) or (e.g. +639171234567)</small>
                        </div>
                        <button type="submit" name="update_phone" class="section-btn">Update Phone Number</button>
                    </form>
                </div>

                <div class="form-section">
                    <h3>Change Password</h3>
                    <?php if (isset($_SESSION['password_error'])): ?>
                    <div class="error-message"><?php echo $_SESSION['password_error']; unset($_SESSION['password_error']); ?></div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['password_success'])): ?>
                    <div class="success-message"><?php echo $_SESSION['password_success']; unset($_SESSION['password_success']); ?></div>
                    <?php endif; ?>
                    <form action="update_settings.php" method="POST" id="passwordForm">
                        <div class="form-group">
                            <label for="new-password">New password:</label>
                            <input type="password" id="new-password" name="new-password" placeholder="Enter new password" minlength="8" required>
                            <small class="form-text">Minimum 8 characters</small>
                        </div>
                        <div class="form-group">
                            <label for="confirm-password">Confirm password:</label>
                            <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm new password" minlength="8" required>
                        </div>
                        <button type="submit" name="update_password" class="section-btn">Change Password</button>
                    </form>
                </div>

                <div class="form-section">
                    <h3>Account Verification</h3>
                    <?php if (isset($_SESSION['verification_error'])): ?>
                    <div class="error-message"><?php echo $_SESSION['verification_error']; unset($_SESSION['verification_error']); ?></div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['verification_success'])): ?>
                    <div class="success-message"><?php echo $_SESSION['verification_success']; unset($_SESSION['verification_success']); ?></div>
                    <?php endif; ?>
                    
                    <div class="verification-status">
                        <p>Status: <strong><?php echo ucfirst(strtolower($user['verification_status'])); ?></strong></p>
                        <?php if ($user['verification_status'] === 'REJECTED' && !empty($user['verification_notes'])): ?>
                            <p>Reason: <?php echo htmlspecialchars($user['verification_notes']); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($user['verification_status'] !== 'VERIFIED'): ?>
                        <form action="upload_verification.php" method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="verification_doc">Upload Verification Document:</label>
                                <input type="file" id="verification_doc" name="verification_doc" accept="image/*,.pdf" required>
                                <small class="form-text">Upload a clear photo of your valid ID (e.g., driver's license, passport, or any government-issued ID)</small>
                            </div>
                            <button type="submit" name="submit_verification" class="section-btn">Submit for Verification</button>
                        </form>
                    <?php else: ?>
                    <div class="verified-badge">
                        <p>Your account has been verified!</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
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

    <script>
        document.getElementById('passwordForm').addEventListener('submit', function(e) {
        const newPassword = document.getElementById('new-password').value;
        const confirmPassword = document.getElementById('confirm-password').value;
    
        const existingErrors = document.querySelectorAll('#passwordForm .error-message');
        existingErrors.forEach(error => error.remove());
    
        if (newPassword !== confirmPassword) {
            e.preventDefault();
            showPasswordError('Passwords do not match!');
            return false;
        }
    
        if (newPassword.length < 8) {
            e.preventDefault();
            showPasswordError('Password must be at least 8 characters long!');
            return false;
        }
    
        return true;
        });

        function showPasswordError(message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;
    
        const formSection = document.querySelector('#passwordForm').closest('.form-section');
        const heading = formSection.querySelector('h3');
        heading.insertAdjacentElement('afterend', errorDiv);
    
        errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    </script>

</body>
</html>