import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';

document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    
    if (calendarEl) {
        // Get user role from data attribute
        const userRole = calendarEl.getAttribute('data-user-role');
        
        // Initialize calendar
        const calendar = new Calendar(calendarEl, {
            plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            height: 'auto',
            editable: userRole === 'admin' || userRole === 'doctor',
            selectable: userRole === 'admin' || userRole === 'doctor',
            selectMirror: true,
            dayMaxEvents: true,
            weekends: true,
            
            // Event sources based on user role
            events: function(fetchInfo, successCallback, failureCallback) {
                // This would typically fetch from your Laravel backend
                let events = [];
                
                if (userRole === 'admin') {
                    // Admin sees all clinic events
                    events = [
                        {
                            id: '1',
                            title: 'Dr. Smith - John Doe',
                            start: '2024-01-15T10:00:00',
                            end: '2024-01-15T10:30:00',
                            backgroundColor: '#3B82F6',
                            borderColor: '#2563EB',
                            extendedProps: {
                                doctor: 'Dr. Smith',
                                patient: 'John Doe',
                                type: 'Consultation',
                                status: 'confirmed'
                            }
                        },
                        {
                            id: '2',
                            title: 'Dr. Johnson - Jane Smith',
                            start: '2024-01-15T14:00:00',
                            end: '2024-01-15T14:30:00',
                            backgroundColor: '#10B981',
                            borderColor: '#059669',
                            extendedProps: {
                                doctor: 'Dr. Johnson',
                                patient: 'Jane Smith',
                                type: 'Follow-up',
                                status: 'confirmed'
                            }
                        },
                        {
                            id: '3',
                            title: 'Dr. Smith - Mike Wilson',
                            start: '2024-01-16T09:00:00',
                            end: '2024-01-16T09:30:00',
                            backgroundColor: '#F59E0B',
                            borderColor: '#D97706',
                            extendedProps: {
                                doctor: 'Dr. Smith',
                                patient: 'Mike Wilson',
                                type: 'Consultation',
                                status: 'pending'
                            }
                        }
                    ];
                } else if (userRole === 'doctor') {
                    // Doctor sees their own appointments
                    events = [
                        {
                            id: '1',
                            title: 'John Doe - Consultation',
                            start: '2024-01-15T10:00:00',
                            end: '2024-01-15T10:30:00',
                            backgroundColor: '#3B82F6',
                            borderColor: '#2563EB',
                            extendedProps: {
                                patient: 'John Doe',
                                type: 'Consultation',
                                status: 'confirmed',
                                phone: '+1234567890'
                            }
                        },
                        {
                            id: '3',
                            title: 'Mike Wilson - Consultation',
                            start: '2024-01-16T09:00:00',
                            end: '2024-01-16T09:30:00',
                            backgroundColor: '#F59E0B',
                            borderColor: '#D97706',
                            extendedProps: {
                                patient: 'Mike Wilson',
                                type: 'Consultation',
                                status: 'pending',
                                phone: '+1234567892'
                            }
                        }
                    ];
                } else if (userRole === 'patient') {
                    // Patient sees their own appointments
                    events = [
                        {
                            id: '1',
                            title: 'Appointment with Dr. Smith',
                            start: '2024-01-20T10:00:00',
                            end: '2024-01-20T10:30:00',
                            backgroundColor: '#8B5CF6',
                            borderColor: '#7C3AED',
                            extendedProps: {
                                doctor: 'Dr. Smith',
                                type: 'Consultation',
                                status: 'confirmed',
                                location: 'Room 101'
                            }
                        },
                        {
                            id: '2',
                            title: 'Follow-up with Dr. Johnson',
                            start: '2024-01-25T14:00:00',
                            end: '2024-01-25T14:30:00',
                            backgroundColor: '#10B981',
                            borderColor: '#059669',
                            extendedProps: {
                                doctor: 'Dr. Johnson',
                                type: 'Follow-up',
                                status: 'confirmed',
                                location: 'Room 203'
                            }
                        }
                    ];
                }
                
                successCallback(events);
            },
            
            // Event click handler
            eventClick: function(info) {
                const event = info.event;
                const props = event.extendedProps;
                
                let content = `
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-3">${event.title}</h3>
                        <div class="space-y-2 text-sm">
                            <p><strong>Date:</strong> ${event.start.toLocaleDateString()}</p>
                            <p><strong>Time:</strong> ${event.start.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})} - ${event.end.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</p>
                `;
                
                if (userRole === 'admin') {
                    content += `
                        <p><strong>Doctor:</strong> ${props.doctor}</p>
                        <p><strong>Patient:</strong> ${props.patient}</p>
                    `;
                } else if (userRole === 'doctor') {
                    content += `
                        <p><strong>Patient:</strong> ${props.patient}</p>
                        <p><strong>Phone:</strong> ${props.phone}</p>
                    `;
                } else if (userRole === 'patient') {
                    content += `
                        <p><strong>Doctor:</strong> ${props.doctor}</p>
                        <p><strong>Location:</strong> ${props.location}</p>
                    `;
                }
                
                content += `
                            <p><strong>Type:</strong> ${props.type}</p>
                            <p><strong>Status:</strong> <span class="px-2 py-1 text-xs rounded-full ${getStatusClass(props.status)}">${props.status}</span></p>
                        </div>
                    </div>
                `;
                
                showModal({title: 'Appointment Details', content: content});
            },
            
            // Date select handler (for admin and doctor)
            select: function(info) {
                if (userRole === 'admin' || userRole === 'doctor') {
                    // Use the global modal system instead of prompt
                    if (window.UniversalModal) {
                        window.UniversalModal.show(
                            'New Appointment',
                            `
                            <div class="space-y-4">
                                <p class="text-gray-600">Create a new appointment for ${info.start.toLocaleDateString()} at ${info.start.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</p>
                                <input type="text" id="appointment-title" placeholder="Enter appointment title..."
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                            </div>
                            `,
                            {
                                confirmText: 'Create Appointment',
                                onConfirm: function() {
                                    const title = document.getElementById('appointment-title').value.trim();
                                    if (title) {
                                        calendar.addEvent({
                                            title: title,
                                            start: info.start,
                                            end: info.end,
                                            backgroundColor: '#8B5CF6',
                                            borderColor: '#7C3AED'
                                        });
                                        window.UniversalModal.hide();
                                    } else {
                                        window.showError('Error', 'Please enter an appointment title.');
                                    }
                                }
                            }
                        );
                    }
                }
                calendar.unselect();
            }
        });
        
        calendar.render();
    }
});

// Helper function to get status class
function getStatusClass(status) {
    switch(status) {
        case 'confirmed': return 'bg-green-100 text-green-800';
        case 'pending': return 'bg-yellow-100 text-yellow-800';
        case 'completed': return 'bg-blue-100 text-blue-800';
        case 'cancelled': return 'bg-red-100 text-red-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}

// Modal function - now uses the global modal system
function showModal(options) {
    if (window.showInfo) {
        window.showInfo(options.title, options.content);
    } else {
        // Fallback to alert if modal system not available
        alert(options.title + '\n\n' + options.content.replace(/<[^>]*>/g, ''));
    }
}
