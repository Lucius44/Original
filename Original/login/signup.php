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
    <title>Signup - Eye Care Portal</title>
    <link rel="stylesheet" href="css/signup.css">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>

<body>
    <div class="container">
        <div class="signup-form">
            <h2 class="header-title">
                Create Account <img src="../images/eye-care-logo.png" alt="Clear Optics Logo" class="logo">
            </h2>
            <form id="signupForm" action="signup_process.php" method="POST">
            <!----- STEP 1 ----->
                    <div id="step1" class="form-step active">
                    <label for="first_name"><span class="icon">&#128100;</span> First Name:</label>
                    <input type="text" id="first_name" name="first_name" placeholder="Enter your first name" pattern="[A-Za-z\s]+" title="First name should contain only letters and spaces" required>
                    <span id="firstNameError" class="error-message"></span>
    
                    <label for="middle_name"><span class="icon">&#128100;</span> Middle Name:</label>
                    <input type="text" id="middle_name" name="middle_name" placeholder="Enter your middle name" pattern="[A-Za-z\s]*" title="Middle name should contain only letters and spaces">
                    <span id="middleNameError" class="error-message"></span>
    
                    <label for="last_name"><span class="icon">&#128100;</span> Last Name:</label>
                    <input type="text" id="last_name" name="last_name" placeholder="Enter your last name" pattern="[A-Za-z\s]+" title="Last name should contain only letters and spaces" required>
                    <span id="lastNameError" class="error-message"></span>
    
                    <button type="button" onclick="nextStep(2)">Next</button>
                    </div>
                <!----- STEP 2 ----->
                <div id="step2" class="form-step">
                    <label for="birthday"><span class="icon">&#128197;</span> Birthday:</label>
                    <div id="birthday" class="birthday-container">
                        <select id="birth_year" name="birth_year" required>
                            <option value="" disabled selected>Year</option>                            
                            <?php for ($y = date('Y') - 100; $y <= date('Y'); $y++) {
                            echo "<option value='$y'>$y</option>";
                            } ?>
                        </select>
                        <select id="birth_month" name="birth_month" required>
                            <option value="" disabled selected>Month</option>
                            <?php
                            $months = [
                            1 => 'January', 2 => 'February', 3 => 'March',
                            4 => 'April', 5 => 'May', 6 => 'June',
                            7 => 'July', 8 => 'August', 9 => 'September',
                            10 => 'October', 11 => 'November', 12 => 'December'
                            ];
                            foreach ($months as $num => $name) {
                            echo "<option value='$num'>$name</option>";
                            } ?>
                        </select>
                        <select id="birth_day" name="birth_day" required>
                            <option value="" disabled selected>Day</option>
                            <?php for ($d = 1; $d <= 31; $d++) {
                            echo "<option value='$d'>$d</option>";
                            } ?>
                        </select>
                    </div>
                        <span id="birthdayError" class="error-message"></span>
                        <label for="gender"><span class="icon"><i class="fas fa-user"></i></span> Gender:</label>
                        <select id="gender" name="gender" required>
                            <option value="" disabled selected>Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                        <span id="genderError" class="error-message"></span>
                        <button type="button" onclick="nextStep(3)">Next</button>
                </div>
                <!----- STEP 3 ----->
                <div id="step3" class="form-step">
                    <label for="email"><span class="icon">&#128231;</span> Email:</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="Enter your Gmail (e.g., example@gmail.com)" 
                            pattern="[a-zA-Z0-9._%+-]+@gmail\.com$" 
                            title="Only Gmail accounts are allowed (e.g., example@gmail.com)" 
                            required>
                        <span id="emailError" class="error-message"></span>
                    <label for="password"><span class="icon">&#128274;</span> Password:</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    <span id="passwordError" class="error-message"></span>
                    <label for="confirm_password"><span class="icon">&#128274;</span> Confirm Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                    <span id="confirmPasswordError" class="error-message"></span>
                    <button type="button" onclick="nextStep(4)">Next</button>
                </div>
                <!----- STEP 4 ----->
                <div id="step4" class="form-step">
                    <div class="g-recaptcha" data-sitekey="6Lc1bukqAAAAAITUu0vcGmUUYV3D4ehlEAiImAbl"></div>
                    <span id="recaptchaError" class="error-message"></span>
                    <div class="tac">
                        <div class="terms-checkbox-container">
                            <input type="checkbox" id="terms" name="terms" required>
                        </div>
                        <p class="terms-text">
                            I agree to the <a href="terms_condition.php" target="_blank">Terms and Conditions</a>
                        </p>
                    </div>
                    <span id="termsError" class="error-message"></span>
                    <button type="submit">Sign Up</button>
                </div>
            </form>
                <p>Already have an account? <a href="login.php" class="login-link">Login here</a></p>
        </div>
    </div>
        <script src="js/signup.js"></script>
</body>
</html>
