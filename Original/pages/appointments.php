<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit;
}

date_default_timezone_set('Asia/Manila');

require_once 'database.php';
$user_id = $_SESSION['user_id'];

$sql = "SELECT verification_status FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if ($user['verification_status'] !== 'VERIFIED') {
    $_SESSION['verification_required'] = true;
    header("Location: homepage.php");
    exit;
}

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

function formatDate($dateStr) {
    return date('F j, Y', strtotime($dateStr));
}

function formatTime($timeStr) {
    return date('h:i A', strtotime($timeStr));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $service = $_POST['service'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $timezone = 'Asia/Manila';

    $sql = "SELECT * FROM appointments WHERE user_id = ? AND date >= CURDATE() AND status NOT IN ('CANCELLED', 'COMPLETED', 'NO-SHOW') ORDER BY date, time LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'error' => 'You already have an active upcoming appointment. Please complete or cancel it before scheduling a new one.']);
        $stmt->close();
        exit;
    }
    $stmt->close();

    $sql = "SELECT COUNT(*) as count FROM appointments WHERE date = ? AND status NOT IN ('CANCELLED', 'COMPLETED', 'NO-SHOW')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $appointmentCount = $row['count'];
    $stmt->close();

    if ($appointmentCount >= 5) {
        echo json_encode(['success' => false, 'error' => 'The maximum number of appointments for this day has been reached.']);
        exit;
    }

    $sql = "SELECT * FROM appointments WHERE date = ? AND time = ? AND status NOT IN ('CANCELLED', 'COMPLETED', 'NO-SHOW')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $date, $time);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'error' => 'Time slot is already booked.']);
        $stmt->close();
        exit;
    }
    $stmt->close();

    $sql = "INSERT INTO appointments (user_id, service, description, date, time, timezone, status) 
            VALUES (?, ?, ?, ?, ?, ?, 'PENDING')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssss", $user_id, $service, $description, $date, $time, $timezone);

if ($stmt->execute()) {
    $appointmentId = $conn->insert_id;
    echo json_encode(['success' => true, 'appointmentId' => $appointmentId]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}
    $stmt->close();
    exit;
}

$user_name = '';
$latest_appointment = null;

$sql = "SELECT first_name, middle_name, last_name FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $user_name = trim($row['first_name'] . ' ' . ($row['middle_name'] ? $row['middle_name'] . ' ' : '') . $row['last_name']);
}
$stmt->close();

$sql = "SELECT id, service, description, date, time, timezone, status FROM appointments 
        WHERE user_id = ? AND date >= CURDATE() 
        AND status NOT IN ('CANCELLED', 'COMPLETED', 'NO-SHOW') 
        ORDER BY date ASC, time ASC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $latest_appointment = $row;
}
$stmt->close();

$all_appointments = [];
$sql = "SELECT service, description, date, time, timezone FROM appointments WHERE status NOT IN ('CANCELLED', 'COMPLETED', 'NO-SHOW')";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $all_appointments[] = $row;
    }
}

$user_appointments = [];
$sql = "SELECT service, description, date, time, timezone, status FROM appointments WHERE user_id = ? AND status NOT IN ('CANCELLED', 'COMPLETED', 'NO-SHOW')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $user_appointments[] = $row;
    }
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Scheduler</title>
    <link href="css/appointments.css" rel="stylesheet">
    <link href="css/fullcalendar.css" rel="stylesheet">
</head>

<body>
    <header>
        <div class="logo">
            <a href="#top" class="logo-link">
                <img src="../images/eye-care-logo.png" alt="Clear Optics Logo" class="logo-img">
                <span class="logo-text">ClearOptics</span>
            </a>
        </div>
        <nav>
            <ul class="nav-right">
                <li><a href="homepage.php">Home</a></li>
            </ul>
            <div class="profile-dropdown">
                <img src="<?php echo $profile_avatar_url; ?>" alt="Profile" class="profile-avatar">
                <div class="dropdown-content">
                    <a href="profile.php">Profile</a>
                    <a href="settings.php">Account Settings</a>
                    <a href="../login/logout.php">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <div class="header-buttons-container">
        <div class="header-buttons-overlay"></div>
        <h1>Schedule Your Appointments</h1>
        <div class="view-buttons-container">
            <button id="dayViewBtn">Day View</button>
            <button id="monthViewBtn">Month View</button>
        </div>
    </div>

    <div class="calendar-container">
            <div id="calendar"></div>
    </div>

    <!-- Your Current Appointment Section -->
    <div class="current-appointment-container">
        <h2>Your Current Appointment</h2>
        <p>Hello, <span id="userName"><?php echo htmlspecialchars($user_name); ?></span>, don't forget your appointment 😊.</p>
        <div class="appointment-details" id="appointmentDetails">
            <?php if ($latest_appointment): ?>
            <p><strong>Status:</strong> <span id="appointmentStatus"><?php echo $latest_appointment['status']; ?></span></p>
            <p><strong>Date:</strong> <span id="appointmentDate"><?php echo formatDate($latest_appointment['date']); ?></span></p>
            <p><strong>Time:</strong> <span id="appointmentTime"><?php echo formatTime($latest_appointment['time']); ?></span></p>
            <p><strong>Service:</strong> <span id="appointmentService"><?php echo htmlspecialchars($latest_appointment['service']); ?></span></p>
            <p><strong>Details:</strong> <span id="appointmentDescription"><?php echo htmlspecialchars($latest_appointment['description']); ?></span></p>
            <button id="cancelAppointmentBtn" class="cancel-btn">Cancel Appointment</button>
            <?php else: ?>
            <p>You have no upcoming appointment.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Appointment Scheduling Modal -->
    <div id="appointmentModal" class="modal">
        <div class="modal-content">
                <span class="close">&times;</span>
                <h2>Schedule an Appointment</h2>
                <p id="selectedDateDisplay"></p>
                <p id="timezoneDisplay">All times are in Philippine Standard Time (UTC+8).</p>

            <form id="appointmentForm" method="POST">
                    <label for="eventService">Services:</label><br>
                <select id="eventService" name="service" required>
                    <option value="" style="color: #0096FF;" selected disabled>Select a Service</option>
                    <option value="Comprehensive Eye Exam">Comprehensive Eye Exam</option>
                    <option value="Pediatric Eye Care">Pediatric Eye Care</option>
                    <option value="Vision Therapy">Vision Therapy</option>
                    <option value="Prescription Eyeglasses">Prescription Eyeglasses</option>
                    <option value="Contact Lens Fitting">Contact Lens Fitting</option>
                    <option value="Glasses Lens Replacement">Glasses Lens Replacement</option>
                </select><br><br>

                <label for="eventDescription">Description:</label><br>
                <input type="text" id="eventDescription" name="description" placeholder="(Optional)" maxlength="100"><br>
                <div id="charCounter">100 characters remaining</div><br>

                <label for="eventTime">Available Time:</label><br>
                <select id="eventTime" name="time" required>
                    <option value="" style="color: #0096FF;" selected disabled>Select a Time</option>
                </select><br><br>

                <input type="hidden" id="selectedDate" name="date"><br>
                <input type="hidden" name="timezone" value="Asia/Manila">

                <button type="submit">Request Appointment</button>
            </form>
        </div>
    </div>

    <!-- Today's Booked Appointments Modal -->
    <div id="todayModal" class="modal">
        <div class="modal-content">
            <span class="close" id="todayClose">&times;</span>
            <h2>Booked Appointments Today</h2>
            <div id="todayAppointmentsList"></div>
        </div>
    </div>

    <!-- Cancellation Modal -->
    <div id="cancellationModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Cancel Appointment</h2>
            <p>Please provide a reason for cancellation (max 100 characters):</p>
            <textarea id="cancellationReason" rows="4" placeholder="Enter your reason here..." maxlength="100"></textarea>
            <div id="cancelCharCounter">100 characters remaining</div>
            <div class="modal-buttons">
                <button id="confirmCancelBtn" class="cancel-btn">Confirm Cancellation</button>
                <button id="dontCancelBtn" class="keep-btn">Don't Cancel</button>
            </div>
        </div>
    </div>

    <!-- Error Notification Modal -->
    <div id="errorModal" class="modal">
        <div class="modal-content">
            <span class="close" id="errorClose">&times;</span>
            <h2>Error</h2>
            <p id="errorMessage">This is an error message!</p>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmationModal" class="modal">
        <div class="modal-content">
            <span class="close" id="confirmClose">&times;</span>
            <h2>Confirm Cancellation</h2>
            <p>Are you sure you want to cancel this appointment?</p>
            <div class="modal-buttons">
                <button id="confirmCancel">Yes, Cancel</button>
                <button id="dontCancel">No, Keep It</button>
            </div>
        </div>
    </div>

    <script>
        const allAppointments = <?php echo json_encode($all_appointments); ?>;
        const userAppointments = <?php echo json_encode($user_appointments); ?>;
    </script>

    <script>
        const appointmentData = {
        id: <?php echo $latest_appointment ? $latest_appointment['id'] : 'null'; ?>,
        };
    </script>

    <script src="js/appointments.js"></script>
    <script src="js/fullcalendar.js"></script>
</body>
</html>