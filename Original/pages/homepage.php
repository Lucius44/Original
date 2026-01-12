<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit;
}

require_once 'database.php';

$user_id = $_SESSION['user_id'];
$sql = "SELECT gender FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($gender);
$stmt->fetch();
$stmt->close();

$default_profile_pictures = [
    'male' => '../images/male-default.png',
    'female' => '../images/female-default.png',
];

$profile_avatar_url = $default_profile_pictures[$gender] ?? '../images/genderless.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Scheduler</title>
    <link rel="stylesheet" href="css/homepage.css">   
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
</head>

<body id="top">
    <?php if (isset($_SESSION['verification_required'])): ?>
    <div class="verification-modal">
        <div class="modal-content">
            <h3>VERIFY YOUR ACCOUNT TO SCHEDULE AN APPOINTMENT</h3>
            <p>Please verify your account before booking an appointment.</p>
            <a href="settings.php" class="verify-link">Go to Account Settings</a> and upload a photo of your ID/Card/Document to verify your account.
            <button class="close-modal" onclick="closeVerificationModal()">Close</button>
        </div>
    </div>
    <?php unset($_SESSION['verification_required']); ?>
    <?php endif; ?>

    <header>
        <div class="logo">
            <a href="#top" class="logo-link">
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
                <li><a href="#about-us">About Us</a></li>
                <li><a href="#our-services">Our Services</a></li>
                <li><a href="#contact-us">Contact Us</a></li>
                <li><a href="appointments.php">Book Appointment</a></li>
                <li class="desktop-avatar">
                    <a href="#" onclick="toggleDropdown(event)">
                        <img src="<?php echo $profile_avatar_url; ?>" alt="Profile" class="profile-avatar">
                    </a>
                    <ul class="dropdown-menu" id="dropdownMenu">
                        <li><a href="profile.php">Profile</a></li>
                        <li><a href="settings.php">Account Settings</a></li>
                        <li><a href="../login/logout.php">Logout</a></li>
                    </ul>
                </li>
                <li class="mobile-dropdown">
                    <a href="profile.php">Profile</a>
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

    <section id="hero" class="hero-wrapper">
        <div class="hero-overlay"></div>
        <div class="hero-text">
            <h1>Welcome to Clear Optics</h1>
            <p>Your vision, our care. Book an appointment online today!</p>
            <a href="appointments.php" class="book-now-btn">Book Now</a>
        </div>
    </section>

    <section id="about-us" class="info-section">
        <div class="info-box">
            <img src="../images/aboutusimage.png" alt="About Us GIF" class="about-us-gif">
            <div class="info-content">
                <h2>About Us</h2>
                <p>At Clear Optics, we provide top-notch optometric services to the community of Barangay San Cristobal, Calamba, Laguna. We strive to ensure that your vision is in the best care possible.</p>
            </div>
        </div>
    </section>

    <section id="our-services" class="info-section">
        <div class="info-box">
            <h2>Our Services</h2>
            <div class="service-row">
                <div class="service-item">
                    <h3>Comprehensive Eye Exam</h3>
                    <div class="service-content">
                        <img src="../images/comprehensiveeyeexam.png" alt="Comprehensive Eye Exam" class="service-image">
                    </div>
                </div>
                <div class="service-item">
                    <h3>Pediatric Eye Care</h3>
                    <div class="service-content">
                        <img src="../images/pediatriceyecare.png" alt="Pediatric Eye Care" class="service-image">
                    </div>
                </div>
                <div class="service-item">
                    <h3>Vision Therapy</h3>
                    <div class="service-content">
                        <img src="../images/visiontherapy.png" alt="Vision Therapy" class="service-image">
                    </div>
                </div>
            </div>
            <div class="service-row">
                <div class="service-item">
                    <h3>Prescription Eyeglasses</h3>
                    <div class="service-content">
                        <img src="../images/prescriptioneyeglasses.png" alt="Prescription Eyeglasses" class="service-image">
                    </div>
                </div>
                <div class="service-item">
                    <h3>Contact Lens Fitting</h3>
                    <div class="service-content">
                        <img src="../images/contactlensfitting.png" alt="Contact Lens Fitting" class="service-image">
                    </div>
                </div>
                <div class="service-item">
                    <h3>Glasses Lens Replacement</h3>
                    <div class="service-content">
                        <img src="../images/glassesreplacement.png" alt="Glasses Lens Replacement" class="service-image">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact-us" class="info-section">
        <div class="info-box">
            <div class="info-content">
                <h2>Contact Us</h2>
                <p>Email: clearoptics@gmail.com</p>
                <p>Phone: 09458264969</p>
                <p>Address: Barangay San Cristobal, Calamba, Laguna</p>
            </div>
            <img src="../images/glassescouple.png" alt="Contact Us Image" class="contact-us-img">
        </div>
    </section>

    <footer>
        <p>&copy; Clear Optics. All Rights Reserved.</p>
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

        function closeVerificationModal() {
            document.querySelector('.verification-modal').style.display = 'none';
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