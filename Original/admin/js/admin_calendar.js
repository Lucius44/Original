document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    
    // Check screen width
    const isMobile = window.matchMedia('(max-width: 768px)').matches;
    
    // Initialize FullCalendar
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: isMobile ? 'timeGridDay' : 'dayGridMonth',
        contentHeight: 'auto',
        headerToolbar: {
            left: isMobile ? 'dayGridMonth,timeGridDay' : 'dayGridMonth,timeGridDay',
            center: 'title',
            right: isMobile ? 'prev,next' : 'prev,next today'
        },
        views: {
            timeGridDay: {
                buttonText: 'Day View',
                allDaySlot: false, // Remove the all-day slot
                slotMinTime: '09:00:00', // Start at 9 AM
                slotMaxTime: '18:00:00', // End at 6 PM
                slotDuration: '01:00:00', // 1 hour slots
                slotLabelInterval: '01:00:00' // Show labels every hour
            },
            dayGridMonth: {
                buttonText: 'Month View'
            }
        },
        events: allAppointments.map(appointment => {
            const [hour, minute] = appointment.time.split(':');
            const intHour = parseInt(hour, 10);
            const ampm = intHour >= 12 ? 'PM' : 'AM';
            const formattedHour = (intHour % 12) || 12;
            
            return {
                title: `${appointment.first_name} ${appointment.last_name} - ${appointment.service}`,
                start: `${appointment.date}T${appointment.time}`,
                extendedProps: {
                    description: appointment.description,
                    patient: `${appointment.first_name} ${appointment.last_name}`
                },
                color: getEventColor(appointment.service),
                textColor: '#ffffff'
            };
        }),
        eventContent: function(info) {
            // Custom event rendering
            const eventEl = document.createElement('div');
            eventEl.classList.add('fc-event-main');
            
            const timeEl = document.createElement('div');
            const [hour, minute] = info.event.startStr.split('T')[1].split(':');
            const intHour = parseInt(hour, 10);
            const ampm = intHour >= 12 ? 'PM' : 'AM';
            const formattedHour = (intHour % 12) || 12;
            timeEl.textContent = `${formattedHour}:${minute} ${ampm}`;
            timeEl.style.fontWeight = 'bold';
            
            const titleEl = document.createElement('div');
            titleEl.textContent = info.event.title;
            
            eventEl.appendChild(timeEl);
            eventEl.appendChild(titleEl);
            
            return { domNodes: [eventEl] };
        },
        eventClick: function(info) {
            // Show appointment details when clicked
            const event = info.event;
            const modal = document.createElement('div');
            modal.style.position = 'fixed';
            modal.style.zIndex = '1000';
            modal.style.left = '0';
            modal.style.top = '0';
            modal.style.width = '100%';
            modal.style.height = '100%';
            modal.style.backgroundColor = 'rgba(0,0,0,0.5)';
            modal.style.display = 'flex';
            modal.style.justifyContent = 'center';
            modal.style.alignItems = 'center';
        
            // Trim the description and replace multiple spaces/newlines with single space
            const cleanDescription = event.extendedProps.description 
                ? event.extendedProps.description.trim().replace(/\s+/g, ' ')
                : 'None';
        
            const modalContent = document.createElement('div');
            modalContent.style.backgroundColor = 'white';
            modalContent.style.padding = '20px';
            modalContent.style.borderRadius = '8px';
            modalContent.style.maxWidth = '500px';
            modalContent.style.width = '80%';
            modalContent.style.maxHeight = '80vh';
            modalContent.style.overflowY = 'auto';
        
            modalContent.innerHTML = `
                <h2 style="margin-bottom: 15px; color: #2c3e50;">Appointment Details</h2>
                <p style="margin: 10px 0;"><strong>Patient:</strong> ${event.extendedProps.patient}</p>
                <p style="margin: 10px 0;"><strong>Service:</strong> ${event.title.split('-')[1]?.trim()}</p>
                <p style="margin: 10px 0;"><strong>Date:</strong> ${event.start.toLocaleDateString()}</p>
                <p style="margin: 10px 0;"><strong>Time:</strong> ${event.start.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</p>
                <div style="margin: 10px 0;">
                    <strong>Description:</strong> 
                    <div style="word-wrap: break-word; margin-top: 5px; padding: 10px; background: #f8f9fa; border-radius: 4px;">
                        ${cleanDescription}
                    </div>
                </div>
                <button id="closeModal" style="margin-top: 20px; padding: 8px 16px; background: #0096FF; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%;">Close</button>
            `;
        
            modal.appendChild(modalContent);
            document.body.appendChild(modal);
        
            document.getElementById('closeModal').addEventListener('click', function() {
                document.body.removeChild(modal);
            });
        },
        eventDidMount: function(info) {
            // Add tooltip
            info.el.setAttribute('title', `${info.event.extendedProps.patient}\n${info.event.title.split('-')[1]?.trim()}\n${info.event.extendedProps.description || ''}`);
        }
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.matchMedia('(max-width: 768px)').matches) {
            calendar.changeView('timeGridDay');
        } else {
            calendar.changeView('dayGridMonth');
        }
    });
    
    calendar.render();
    
    // Helper function to assign colors based on service type
    function getEventColor(service) {
        const colors = {
            'Comprehensive Eye Exam': '#3498db',
            'Pediatric Eye Care': '#e74c3c',
            'Vision Therapy': '#2ecc71',
            'Prescription Eyeglasses': '#f39c12',
            'Contact Lens Fitting': '#9b59b6',
            'Glasses Lens Replacement': '#1abc9c'
        };
        return colors[service] || '#0096FF';
    }
});