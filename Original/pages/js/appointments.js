document.addEventListener('DOMContentLoaded', function () {
    // DOM Elements
    const calendarEl = document.getElementById('calendar');
    const modal = document.getElementById('appointmentModal');
    const todayModal = document.getElementById('todayModal');
    const closeModal = document.getElementsByClassName('close')[0];
    const todayClose = document.getElementById('todayClose');
    const form = document.getElementById('appointmentForm');
    const today = new Date().toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' });
    const errorModal = document.getElementById('errorModal');
    const errorClose = document.getElementById('errorClose');
    const errorMessage = document.getElementById('errorMessage');
    const cancellationModal = document.getElementById('cancellationModal');
    const confirmCancelBtn = document.getElementById('confirmCancelBtn');
    const dontCancelBtn = document.getElementById('dontCancelBtn');
    const confirmationModal = document.getElementById('confirmationModal');
    const cancellationReason = document.getElementById('cancellationReason');
    const cancelCharCounter = document.getElementById('cancelCharCounter');
    const descriptionInput = document.getElementById('eventDescription');
    const charCounter = document.getElementById('charCounter');
    const timezone = 'Philippine Standard Time (UTC+8)';

    // Initialize
    document.getElementById('timezoneDisplay').textContent = `All times are in ${timezone}.`;
    
    if (descriptionInput && charCounter) {
        descriptionInput.addEventListener('input', updateCharCounter);
        updateCharCounter();
    }

    if (cancellationReason && cancelCharCounter) {
        cancellationReason.addEventListener('input', updateCancelCharCounter);
        updateCancelCharCounter();
    }

    // Helper Functions
    function updateCharCounter() {
        const remaining = 100 - descriptionInput.value.length;
        charCounter.textContent = `${remaining} characters remaining`;
        
        if (remaining < 50) {
            charCounter.style.color = remaining < 10 ? 'red' : 'orange';
        } else {
            charCounter.style.color = '';
        }
    }

    function updateCancelCharCounter() {
        const remaining = 100 - cancellationReason.value.length;
        cancelCharCounter.textContent = `${remaining} characters remaining`;
        
        if (remaining < 50) {
            cancelCharCounter.style.color = remaining < 10 ? 'red' : 'orange';
        } else {
            cancelCharCounter.style.color = '';
        }
    }

    function showErrorModal(message) {
        const errorMessage = document.getElementById('errorMessage');
        errorMessage.innerHTML = message;
        
        if (message.includes("VERIFY YOUR ACCOUNT")) {
            errorMessage.innerHTML += '<br><a href="settings.php" style="color: #0096FF; text-decoration: underline;">Go to Settings</a>';
        }
        
        errorModal.style.display = 'block';
    }

    function formatDate(dateStr) {
        const date = new Date(dateStr);
        const options = { year: 'numeric', month: 'long', day: 'numeric', timeZone: 'Asia/Manila' };
        return date.toLocaleDateString('en-US', options);
    }

    function formatTime(timeStr) {
        const [hour, minute] = timeStr.split(':');
        const hourInt = parseInt(hour, 10);
        const ampm = hourInt >= 12 ? 'PM' : 'AM';
        const formattedHour = hourInt % 12 || 12;
        return `${formattedHour}:${minute} ${ampm}`;
    }

    function attachCancelButtonListener() {
        const cancelBtn = document.getElementById('cancelAppointmentBtn');
        if (cancelBtn) {
            cancelBtn.addEventListener('click', function() {
                const status = document.getElementById('appointmentStatus').textContent;
                
                if (status === 'PENDING') {
                    confirmationModal.style.display = 'block';
                } else {
                    cancellationModal.style.display = 'block';
                }
            });
        }
    }

    function generateTimeOptions() {
        const selectTime = document.getElementById('eventTime');
        selectTime.innerHTML = '';

        const placeholderOption = document.createElement('option');
        placeholderOption.value = '';
        placeholderOption.innerText = 'Select a Time';
        placeholderOption.selected = true;
        placeholderOption.disabled = true;
        placeholderOption.style.color = '#0096FF';
        selectTime.appendChild(placeholderOption);

        const times = [];
        for (let i = 9; i <= 17; i++) {
            const hour = i % 12 === 0 ? 12 : i % 12;
            const ampm = i < 12 ? 'AM' : 'PM';
            const time = `${hour}:00 ${ampm}`;
            times.push(time);
        }

        times.forEach(time => {
            const option = document.createElement('option');
            option.value = time;
            option.innerText = time;
            selectTime.appendChild(option);
        });
    }

    function disableBookedTimeSlots(date) {
        const selectTime = document.getElementById('eventTime');
        const bookedTimes = allAppointments
            .filter(appointment => appointment.date === date)
            .map(appointment => {
                const [hour, minute] = appointment.time.split(':');
                const ampm = hour >= 12 ? 'PM' : 'AM';
                const formattedHour = (hour % 12) || 12;
                return `${formattedHour}:${minute} ${ampm}`;
            });

        Array.from(selectTime.options).forEach(option => {
            option.disabled = false;
            if (bookedTimes.includes(option.value)) {
                option.disabled = true;
            }
        });
    }

    function isDailyLimitReached(date) {
        const dailyAppointments = allAppointments.filter(
            (appointment) => appointment.date === date
        );
        return dailyAppointments.length >= 5;
    }

    function hasUpcomingAppointment() {
        return userAppointments.some(appointment => appointment.date >= today);
    }

    function showTodayAppointments() {
        const todayAppointments = allAppointments.filter(appointment => appointment.date === today);
        const todayAppointmentsList = document.getElementById('todayAppointmentsList');
        todayAppointmentsList.innerHTML = '';

        const times = ['9:00 AM', '10:00 AM', '11:00 AM', '12:00 PM', '1:00 PM', '2:00 PM', '3:00 PM', '4:00 PM', '5:00 PM'];

        times.forEach(time => {
            const isBooked = todayAppointments.some(appointment => formatTime(appointment.time) === time);
            const p = document.createElement('p');
            p.textContent = `${time}: ${isBooked ? 'BOOKED' : 'NONE'}`;
            p.className = isBooked ? 'booked' : 'none';
            todayAppointmentsList.appendChild(p);
        });

        todayModal.style.display = 'block';
    }

    function openModalForDate(date) {
        fetch('check_verification.php')
            .then(response => {
                if (!response.ok) throw new Error('Verification check failed');
                return response.json();
            })
            .then(data => {
                if (!data.verified) {
                    showErrorModal(`
                        VERIFY YOUR ACCOUNT TO SCHEDULE AN APPOINTMENT.<br><br>
                        Current status: <strong>${data.status || 'UNVERIFIED'}</strong><br><br>
                        Please upload your ID for verification in Settings.
                    `);
                    return;
                }
                
                const formattedDate = new Date(date).toISOString().split('T')[0];
                
                if (formattedDate === today) {
                    showTodayAppointments();
                    return;
                }

                if (hasUpcomingAppointment()) {
                    showErrorModal("You already have an upcoming appointment. Please complete it before scheduling a new one.");
                    return;
                }

                generateTimeOptions();
                disableBookedTimeSlots(formattedDate);
                document.getElementById('selectedDate').value = formattedDate;
                document.getElementById('selectedDateDisplay').textContent = `Selected Date: ${formattedDate}`;
                modal.style.display = 'block';
                
                if (descriptionInput && charCounter) {
                    updateCharCounter();
                }
            })
            .catch(error => {
                console.error('Verification check error:', error);
                showErrorModal("We couldn't verify your account status. Please try again.");
            });
    }

    // Event Listeners
    attachCancelButtonListener();
    
    document.getElementById('confirmCancel').addEventListener('click', function() {
        confirmationModal.style.display = 'none';
        cancelAppointment();
    });
    
    document.getElementById('dontCancel').addEventListener('click', function() {
        confirmationModal.style.display = 'none';
    });
    
    document.getElementById('confirmClose').addEventListener('click', function() {
        confirmationModal.style.display = 'none';
    });

    confirmCancelBtn.addEventListener('click', function() {
        const reason = document.getElementById('cancellationReason').value;
        if (reason.trim() === '') {
            alert('Please provide a cancellation reason');
            return;
        }
        if (reason.length > 100) {
            alert('Cancellation reason cannot exceed 100 characters');
            return;
        }
        cancelAppointment(reason);
        
        if (cancelCharCounter) {
            cancelCharCounter.textContent = '100 characters remaining';
            cancelCharCounter.style.color = '';
        }
    });

    dontCancelBtn.addEventListener('click', function() {
        cancellationModal.style.display = 'none';
    });
    
    errorClose.onclick = function () {
        errorModal.style.display = 'none';
    };

    todayClose.onclick = function () {
        todayModal.style.display = 'none';
    };

    window.onclick = function (event) {
        if (event.target === errorModal) {
            errorModal.style.display = 'none';
        }
        if (event.target === todayModal) {
            todayModal.style.display = 'none';
        }
        if (event.target === cancellationModal) {
            cancellationModal.style.display = 'none';
        }
        if (event.target === confirmationModal) {
            confirmationModal.style.display = 'none';
        }
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    };

    closeModal.onclick = () => {
        modal.style.display = 'none';
    };

    // Calendar Initialization
    generateTimeOptions();

    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const startDate = tomorrow.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' });

    const endDate = new Date(tomorrow);
    endDate.setDate(tomorrow.getDate() + 30);
    const endDateStr = endDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' });

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        contentHeight: 'auto',
        slotDuration: '01:00:00',
        slotMinTime: '09:00:00',
        slotMaxTime: '18:00:00',
        timeZone: 'Asia/Manila',
        events: allAppointments.map(appointment => {
            const [hour, minute] = appointment.time.split(':');
            const intHour = parseInt(hour, 10);
            const ampm = intHour >= 12 ? 'PM' : 'AM';
            const formattedHour = (intHour % 12) || 12;

            return {
                title: `${formattedHour}:${minute} ${ampm} has been booked.`,
                start: `${appointment.date}T${appointment.time}`,
                description: appointment.description,
                color: '#0096FF',
            };
        }),
        validRange: {
            start: today,
            end: endDateStr,
        },
        allDaySlot: false,
        slotMinTime: '09:00:00',
        slotMaxTime: '18:00:00',
        eventContent: function (eventInfo) {
            const titleElement = document.createElement('div');
            titleElement.textContent = eventInfo.event.title;
            return { domNodes: [titleElement] };
        },
        dateClick: function (info) {
            openModalForDate(info.dateStr);
        },
        selectable: true,
        select: function (info) {
            const date = info.startStr.split('T')[0];
            openModalForDate(date);
        },
    });

    calendar.render();

    document.getElementById('dayViewBtn').addEventListener('click', () => {
        calendar.changeView('timeGridDay');
    });

    document.getElementById('monthViewBtn').addEventListener('click', () => {
        calendar.changeView('dayGridMonth');
    });

    // Form Submission
    form.addEventListener('submit', async function (event) {
        event.preventDefault();
    
        const dateStr = document.getElementById('selectedDate').value;
        const timeStr = document.getElementById('eventTime').value;
        const service = document.getElementById('eventService').value;
        const description = document.getElementById('eventDescription').value;
    
        const [time, ampm] = timeStr.split(' ');
        let [hour, minute] = time.split(':');
        hour = parseInt(hour, 10);
        if (ampm === 'PM' && hour < 12) hour += 12;
        if (ampm === 'AM' && hour === 12) hour = 0;
        const time24hr = `${hour.toString().padStart(2, '0')}:${minute.padStart(2, '0')}`;
    
        try {
            const dailyCount = await checkDailyAppointments(dateStr);
            if (dailyCount >= 5) {
                showErrorModal("Sorry, the maximum number of appointments for this day has already been reached.");
                return;
            }
    
            const isSlotAvailable = await checkTimeSlotAvailability(dateStr, time24hr);
            if (!isSlotAvailable) {
                showErrorModal("This time slot has just been booked by another user. Please select a different time.");
                disableBookedTimeSlots(dateStr);
                return;
            }
    
            const formattedHour = (hour % 12) || 12;
            const displayAmpm = hour >= 12 ? 'PM' : 'AM';
            const eventTitle = `${formattedHour}:${minute} ${displayAmpm} has been booked.`;
    
            calendar.addEvent({
                title: eventTitle,
                start: `${dateStr}T${time24hr}`,
                description: description,
                color: '#0096FF',
            });
    
            saveAppointmentToDatabase(service, description, dateStr, time24hr)
                .then(success => {
                    if (success) {
                        allAppointments.push({
                            service: service,
                            description: description,
                            date: dateStr,
                            time: time24hr,
                        });
                        userAppointments.push({
                            service: service,
                            description: description,
                            date: dateStr,
                            time: time24hr,
                        });
                        
                        disableBookedTimeSlots(dateStr);
                        updateCurrentAppointment(service, description, dateStr, time24hr);
                        modal.style.display = 'none';
                        form.reset();
                        if (charCounter) {
                            charCounter.textContent = '100 characters remaining';
                            charCounter.style.color = '';
                        }
                    }
                });
    
        } catch (error) {
            console.error('Validation error:', error);
            showErrorModal("An error occurred while validating your appointment. Please try again.");
        }
    });

    // Network Functions
    async function checkDailyAppointments(date) {
        try {
            const response = await fetch(`check_appointments.php?date=${date}`);
            const data = await response.json();
            return data.count;
        } catch (error) {
            console.error('Error checking daily appointments:', error);
            return 5;
        }
    }
    
    async function checkTimeSlotAvailability(date, time) {
        try {
            const response = await fetch(`check_appointments.php?date=${date}&time=${time}`);
            const data = await response.json();
            return data.available;
        } catch (error) {
            console.error('Error checking time slot:', error);
            return false;
        }
    }

    function saveAppointmentToDatabase(service, description, date, time) {
        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'appointments.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4) {
                    if (xhr.status == 200) {
                        const response = JSON.parse(xhr.responseText);
                        if (response.success && response.appointmentId) {
                            appointmentData.id = response.appointmentId;
                            resolve(true);
                        } else {
                            resolve(false);
                        }
                    } else {
                        reject('Error saving appointment.');
                    }
                }
            };
            xhr.send(
                `service=${encodeURIComponent(service)}&description=${encodeURIComponent(description)}&date=${encodeURIComponent(date)}&time=${encodeURIComponent(time)}`
            );
        });
    }

    function updateCurrentAppointment(service, description, date, time) {
        const appointmentDetails = document.getElementById('appointmentDetails');

        if (appointmentDetails) {
            const noAppointmentsMessage = appointmentDetails.querySelector('p');
            if (noAppointmentsMessage && noAppointmentsMessage.textContent.includes("no upcoming appointments")) {
                appointmentDetails.innerHTML = '';
            }

            const formattedDate = formatDate(date);
            const formattedTime = formatTime(time);

            appointmentDetails.innerHTML = `
                <p><strong>Status:</strong> <span id="appointmentStatus">PENDING</span></p>
                <p><strong>Date:</strong> <span id="appointmentDate">${formattedDate}</span></p>
                <p><strong>Time:</strong> <span id="appointmentTime">${formattedTime}</span></p>
                <p><strong>Service:</strong> <span id="appointmentService">${service}</span></p>
                <p><strong>Details:</strong> <span id="appointmentDescription">${description}</span></p>
                <button id="cancelAppointmentBtn" class="cancel-btn">Cancel Appointment</button>
            `;
            
            attachCancelButtonListener();
        }
    }

    function cancelAppointment(reason = '') {
        if (!appointmentData || !appointmentData.id) {
            alert('No appointment found to cancel');
            return;
        }
    
        fetch('cancel_appointment.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                id: appointmentData.id,
                reason: reason
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + (data.error || 'Failed to cancel appointment'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to cancel appointment. Please try again.');
        });
        
        cancellationModal.style.display = 'none';
    }

    // Profile Dropdown
    const profileDropdown = document.querySelector('.profile-dropdown');
    const profileAvatar = document.querySelector('.profile-avatar');
    const dropdownContent = document.querySelector('.dropdown-content');

    profileAvatar.addEventListener('click', function(e) {
        e.stopPropagation();
        dropdownContent.classList.toggle('show');
    });

    document.addEventListener('click', function(event) {
        if (!profileDropdown.contains(event.target)) {
            dropdownContent.classList.remove('show');
        }
    });

    dropdownContent.querySelectorAll('a').forEach(item => {
        item.addEventListener('click', () => {
            dropdownContent.classList.remove('show');
        });
    });
});