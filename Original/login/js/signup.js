function nextStep(step) {
    clearErrors();

    if (step === 2) {
        const firstName = document.getElementById('first_name').value.trim();
        const middleName = document.getElementById('middle_name').value.trim();
        const lastName = document.getElementById('last_name').value.trim();
        const nameRegex = /^[A-Za-z\s]+$/;

    if (!nameRegex.test(firstName)) {
        document.getElementById('firstNameError').textContent = 'First name should only contain letters and spaces.';
        document.getElementById('first_name').focus();
        return;
        }

    if (middleName && !nameRegex.test(middleName)) {
        document.getElementById('middleNameError').textContent = 'Middle name should only contain letters and spaces.';
        document.getElementById('middle_name').focus();
        return;
        }

    if (!nameRegex.test(lastName)) {
        document.getElementById('lastNameError').textContent = 'Last name should only contain letters and spaces.';
        document.getElementById('last_name').focus();
        return;
        }
    }

    if (step === 3) {
        const birthYear = document.getElementById('birth_year').value;
        const birthMonth = document.getElementById('birth_month').value;
        const birthDay = document.getElementById('birth_day').value;
        const gender = document.getElementById('gender').value;

        if (!birthYear || !birthMonth || !birthDay) {
            document.getElementById('birthdayError').textContent = 'Please select a valid Year, Month, and Day for your Birthday.';
            return;
        }

        const today = new Date();
        const birthday = new Date(birthYear, birthMonth - 1, birthDay);
        const age = today.getFullYear() - birthday.getFullYear();
        const ageMonthDifference = today.getMonth() - birthday.getMonth();
        const ageDayDifference = today.getDate() - birthday.getDate();

        const isBirthdayPassed = ageMonthDifference > 0 || (ageMonthDifference === 0 && ageDayDifference >= 0);
        if (age < 18 || (age === 18 && !isBirthdayPassed)) {
            document.getElementById('birthdayError').textContent = 'You must be at least 18 years old to sign up.';
            return;
        }

        if (!gender) {
            document.getElementById('genderError').textContent = 'Please select a Gender.';
            return;
        }
    }

    if (step === 4) {
        const email = document.getElementById('email').value.trim();
        const gmailRegex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/i;
    
        if (!gmailRegex.test(email)) {
            document.getElementById('emailError').textContent = 'Only Gmail accounts are allowed (e.g., example@gmail.com).';
            document.getElementById('email').focus();
            return;
        }

        checkEmailUnique(email, function (isUnique, errorMessage) {
            if (!isUnique) {
                document.getElementById('emailError').textContent = errorMessage || 'This email is already registered. Please use a different email.';
                document.getElementById('email').focus();
                return;
            }

            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            if (password.length < 8) {
                document.getElementById('passwordError').textContent = 'Password must be at least 8 characters long.';
                document.getElementById('password').focus();
                return;
            }

            if (password !== confirmPassword) {
                document.getElementById('confirmPasswordError').textContent = 'Passwords do not match.';
                document.getElementById('confirm_password').focus();
                return;
            }

            showNextStep(step);
        });

        return;
    }

    showNextStep(step);
}

function showNextStep(step) {
    const previousStep = document.querySelector(`#step${step - 1}`);
    const nextStep = document.querySelector(`#step${step}`);
    if (previousStep) previousStep.classList.remove('active');
    if (nextStep) nextStep.classList.add('active');
}

function checkEmailUnique(email, callback) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'check_email.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function () {
        if (xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            if (response.exists) {
                callback(false, 'This email is already registered. Please use a different email.');
            } else {
                callback(true);
            }
        } else {
            callback(false, 'An error occurred while checking the email. Please try again.');
        }
    };

    xhr.send(`email=${encodeURIComponent(email)}`);
}

function clearErrors() {
    const errorMessages = document.querySelectorAll('.error-message');
    errorMessages.forEach((error) => (error.textContent = ''));
}

document.addEventListener("DOMContentLoaded", function () {
    const daySelect = document.getElementById("birth_day");
    const monthSelect = document.getElementById("birth_month");
    const yearSelect = document.getElementById("birth_year");

    function updateDays() {
        const selectedYear = parseInt(yearSelect.value, 10);
        const selectedMonth = parseInt(monthSelect.value, 10);

        if (!selectedYear || !selectedMonth) return;

        const daysInMonth = new Date(selectedYear, selectedMonth, 0).getDate();

        daySelect.innerHTML = "<option value='' disabled selected>Day</option>";

        for (let d = 1; d <= daysInMonth; d++) {
            const option = document.createElement("option");
            option.value = d;
            option.textContent = d;
            daySelect.appendChild(option);
        }
    }

    monthSelect.addEventListener("change", updateDays);
    yearSelect.addEventListener("change", updateDays);
});

document.getElementById('signupForm').addEventListener('submit', function (event) {
    const terms = document.getElementById('terms');
    if (!terms.checked) {
        event.preventDefault();
        document.getElementById('termsError').textContent = 'You must agree to the Terms and Conditions.';
        return;
    }

    const recaptchaResponse = grecaptcha.getResponse();
    if (!recaptchaResponse) {
        event.preventDefault();
        document.getElementById('recaptchaError').textContent = 'Please complete the reCAPTCHA.';
        return;
    }
});
