@extends('layouts.main')

@section('middle')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">My Calendar</h1>
                    <p class="text-gray-600">View your appointments, prescriptions, and medical activities</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-4 h-4 bg-blue-500 rounded"></div>
                        <span class="text-sm text-gray-600">Appointments</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-4 h-4 bg-green-500 rounded"></div>
                        <span class="text-sm text-gray-600">Prescriptions</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendar Container -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6">
                <div id="calendar"></div>
            </div>
        </div>

        <!-- Event Details Modal -->
        <div id="event-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-lg max-w-2xl w-full max-h-screen overflow-y-auto">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 id="modal-title" class="text-xl font-semibold text-gray-900"></h3>
                            <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        <div id="modal-content" class="text-gray-700">
                            <!-- Event details will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">

<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const modal = document.getElementById('event-modal');
    const modalTitle = document.getElementById('modal-title');
    const modalContent = document.getElementById('modal-content');
    const closeModal = document.getElementById('close-modal');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        height: 'auto',
        events: {
            url: '/calendar/events',
            method: 'GET',
            extraParams: {
                _token: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            },
            failure: function() {
                console.error('Failed to fetch calendar events');
                alert('Failed to load calendar events. Please refresh the page.');
            }
        },
        eventClick: function(info) {
            const event = info.event;
            const props = event.extendedProps;
            
            modalTitle.textContent = event.title;
            
            let content = '';
            
            if (props.type === 'appointment') {
                content = `
                    <div class="space-y-4">
                        <div class="border-b border-gray-200 pb-3">
                            <div class="flex items-center mb-2">
                                <svg class="w-6 h-6 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <h4 class="text-lg font-semibold text-gray-900">Appointment Details</h4>
                            </div>
                            <p class="text-sm text-gray-600">${event.start.toLocaleString()}</p>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><strong class="text-gray-700">Doctor:</strong><br><span class="text-blue-600">${props.doctor}</span></div>
                            <div><strong class="text-gray-700">Type:</strong><br><span class="text-gray-600">${props.reason}</span></div>
                            ${props.doctor_specialization ? `<div><strong class="text-gray-700">Specialization:</strong><br><span class="text-gray-600">${props.doctor_specialization}</span></div>` : ''}
                            ${props.location ? `<div><strong class="text-gray-700">Location:</strong><br><span class="text-gray-600">${props.location}</span></div>` : ''}
                        </div>
                        
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <strong class="text-gray-700">Status:</strong> 
                            <span class="inline-block px-2 py-1 rounded-full text-xs font-medium ${getStatusClass(props.status)}">${props.status.toUpperCase()}</span>
                        </div>
                        
                        ${props.symptoms ? `<div><strong class="text-gray-700">Symptoms:</strong><br><p class="text-gray-600 mt-1">${props.symptoms}</p></div>` : ''}
                        ${props.notes ? `<div><strong class="text-gray-700">Notes:</strong><br><p class="text-gray-600 mt-1">${props.notes}</p></div>` : ''}
                        
                        <div class="text-xs text-gray-500 border-t pt-2">
                            Scheduled: ${props.created_at}
                        </div>
                    </div>
                `;
            } else if (props.type === 'prescription') {
                content = `
                    <div class="space-y-4">
                        <div class="border-b border-gray-200 pb-3">
                            <div class="flex items-center mb-2">
                                <svg class="w-6 h-6 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 7.172V5L8 4z"></path>
                                </svg>
                                <h4 class="text-lg font-semibold text-gray-900">Prescription Details</h4>
                            </div>
                            <p class="text-sm text-gray-600">${event.start.toLocaleDateString()}</p>
                        </div>
                        
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h5 class="font-semibold text-green-800 text-lg">${props.medication}</h5>
                            <div class="grid grid-cols-2 gap-2 mt-2 text-sm">
                                <div><strong>Dosage:</strong> ${props.dosage}</div>
                                <div><strong>Frequency:</strong> ${props.frequency}</div>
                                <div><strong>Duration:</strong> ${props.duration}</div>
                                <div><strong>Price:</strong> ${props.price}</div>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><strong class="text-gray-700">Prescribed by:</strong><br><span class="text-blue-600">${props.doctor}</span></div>
                            <div><strong class="text-gray-700">Status:</strong><br><span class="capitalize text-gray-600">${props.status}</span></div>
                            <div><strong class="text-gray-700">Refills Remaining:</strong><br><span class="text-gray-600">${props.refills_remaining}</span></div>
                        </div>
                        
                        ${props.instructions ? `<div><strong class="text-gray-700">Instructions:</strong><br><p class="text-gray-600 mt-1">${props.instructions}</p></div>` : ''}
                        
                        <div class="bg-blue-50 p-3 rounded-lg">
                            <p class="text-sm text-blue-800">
                                <strong>Get this medication:</strong> Visit our <a href="/patient/pharmacy" class="underline">online pharmacy</a> or any partnered pharmacy.
                            </p>
                        </div>
                    </div>
                `;
            }
            
            modalContent.innerHTML = content;
            modal.classList.remove('hidden');
        },
        eventDidMount: function(info) {
            // Add tooltip
            info.el.setAttribute('title', info.event.title);
        }
    });

    calendar.render();

    // Close modal handlers
    closeModal.addEventListener('click', () => {
        modal.classList.add('hidden');
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });

    // Helper function for status colors
    function getStatusClass(status) {
        const classes = {
            'pending': 'bg-yellow-100 text-yellow-800',
            'confirmed': 'bg-green-100 text-green-800',
            'completed': 'bg-blue-100 text-blue-800',
            'cancelled': 'bg-red-100 text-red-800'
        };
        return classes[status] || 'bg-gray-100 text-gray-800';
    }
});
</script>
@endsection
