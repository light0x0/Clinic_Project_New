@extends('layouts.main')
@section('middle')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="  mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Patient Dashboard</h1>
            <p class="mt-2 text-gray-600">Welcome back, {{ auth()->user()->name }}! Here's your health overview.</p>
        </div>

        <!-- Calendar Section -->
        <div class="mb-8 bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">My Appointment Calendar</h3>
                <p class="text-sm text-gray-600">View your upcoming appointments and medical events</p>
            </div>
            <div class="p-6">
                <div id="calendar" data-user-role="patient"></div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Upcoming Appointments -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Upcoming Appointments</h3>
                </div>
                <div class="p-6">
                    @if(isset($nextAppointments) && count($nextAppointments) > 0)
                        <div class="space-y-4">
                            @foreach($nextAppointments as $appointment)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                <span class="text-sm font-medium text-blue-600">
                                                    {{ substr($appointment->doctor_name ?? 'D', 0, 1) }}{{ substr(explode(' ', $appointment->doctor_name ?? 'R')[1] ?? 'R', 0, 1) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <p class="font-medium text-gray-900">Dr. {{ $appointment->doctor_name ?? 'N/A' }}</p>
                                            <p class="text-sm text-gray-600">{{ $appointment->appointment_type ?? 'Consultation' }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">{{ $appointment->date ?? 'N/A' }}</p>
                                        <p class="text-sm text-gray-600">{{ $appointment->time ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-gray-500">No upcoming appointments</p>
                            <a href="{{ route('patient.appointments') }}" class="mt-2 text-purple-600 hover:text-purple-800 font-medium">Schedule an appointment</a>
                        </div>
                    @endif
                    <div class="mt-4">
                        <a href="{{ route('patient.appointments') }}" class="text-purple-600 hover:text-purple-800 font-medium">View all appointments →</a>
                    </div>
                </div>
            </div>

            <!-- Recent Prescriptions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Recent Prescriptions</h3>
                </div>
                <div class="p-6">
                    @if(isset($recentPrescriptions) && count($recentPrescriptions) > 0)
                        <div class="space-y-4">
                            @foreach($recentPrescriptions as $prescription)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $prescription->medication ?? 'N/A' }}</p>
                                        <p class="text-sm text-gray-600">{{ $prescription->dosage ?? 'N/A' }}</p>
                                        <p class="text-sm text-gray-500">Prescribed by Dr. {{ $prescription->doctor_name ?? 'N/A' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full
                                            {{ $prescription->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($prescription->status ?? 'active') }}
                                        </span>
                                        <p class="text-sm text-gray-500 mt-1">{{ $prescription->date ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-gray-500">No recent prescriptions</p>
                        </div>
                    @endif
                    <div class="mt-4">
                        <a href="{{ route('patient.prescriptions') }}" class="text-purple-600 hover:text-purple-800 font-medium">View all prescriptions →</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8 bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="{{ route('patient.appointments') }}" class="flex flex-col items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                        <svg class="w-8 h-8 text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span class="text-sm font-medium text-blue-900">Book Appointment</span>
                    </a>

                    <a href="{{ route('patient.prescriptions') }}" class="flex flex-col items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                        <svg class="w-8 h-8 text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span class="text-sm font-medium text-green-900">View Prescriptions</span>
                    </a>

                    <a href="{{ route('patient.profile') }}" class="flex flex-col items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                        <svg class="w-8 h-8 text-yellow-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span class="text-sm font-medium text-yellow-900">My Profile</span>
                    </a>

                    <a href="#" class="flex flex-col items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                        <svg class="w-8 h-8 text-purple-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-sm font-medium text-purple-900">Help & Support</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Calendar script loading...');
    const calendarEl = document.getElementById('calendar');
    console.log('Calendar element found:', calendarEl);

    if (calendarEl) {
        console.log('Initializing FullCalendar...');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            height: 'auto',
            events: function(fetchInfo, successCallback, failureCallback) {
                console.log('Fetching calendar events...', fetchInfo);

                fetch('/calendar/events?start=' + fetchInfo.startStr + '&end=' + fetchInfo.endStr, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    }
                })
                .then(response => {
                    console.log('Calendar response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Calendar events received:', data);
                    successCallback(data);
                })
                .catch(error => {
                    console.error('Calendar fetch error:', error);
                    failureCallback(error);
                });
            },
            eventClick: function(info) {
                const event = info.event;
                const props = event.extendedProps;

                let content = '';
                let modalTitle = '';

                if (props.type === 'appointment') {
                    modalTitle = `📅 ${event.title}`;
                    content = `
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Dr. ${props.doctor}</h4>
                                        <p class="text-xs text-gray-600">${props.doctor_specialization || 'General Practice'}</p>
                                    </div>
                                </div>
                                <span class="px-2 py-1 text-xs font-medium rounded-full ${getStatusClass(props.status)}">
                                    ${props.status.charAt(0).toUpperCase() + props.status.slice(1)}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="bg-gray-50 p-3 rounded-lg">
                                    <div class="flex items-center space-x-1 mb-1">
                                        <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10m6-10v10m-6-4h6"></path>
                                        </svg>
                                        <span class="text-xs font-medium text-gray-700">Date</span>
                                    </div>
                                    <p class="text-sm text-gray-900">${event.start.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}</p>
                                </div>

                                <div class="bg-gray-50 p-3 rounded-lg">
                                    <div class="flex items-center space-x-1 mb-1">
                                        <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span class="text-xs font-medium text-gray-700">Time</span>
                                    </div>
                                    <p class="text-sm text-gray-900">${event.start.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })}</p>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Type:</span>
                                    <span class="text-sm text-gray-900">${props.reason || 'General Consultation'}</span>
                                </div>

                                ${props.location ? `
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Location:</span>
                                    <span class="text-sm text-gray-900">${props.location}</span>
                                </div>
                                ` : ''}

                                ${props.symptoms ? `
                                <div>
                                    <span class="text-sm font-medium text-gray-700">Symptoms:</span>
                                    <p class="text-sm text-gray-900 mt-1">${props.symptoms}</p>
                                </div>
                                ` : ''}

                                ${props.notes ? `
                                <div>
                                    <span class="text-sm font-medium text-gray-700">Notes:</span>
                                    <p class="text-sm text-gray-900 mt-1">${props.notes}</p>
                                </div>
                                ` : ''}
                            </div>

                            <div class="bg-purple-50 border border-purple-200 p-3 rounded-lg">
                                <div class="flex items-start space-x-2">
                                    <svg class="w-4 h-4 text-purple-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div>
                                        <h6 class="text-sm font-medium text-purple-900">Reminder</h6>
                                        <p class="text-xs text-purple-800 mt-1">Arrive 15 minutes early with ID and insurance card.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                } else if (props.type === 'prescription') {
                    modalTitle = `💊 ${event.title}`;
                    content = `
                        <div class="space-y-4">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900">Dr. ${props.doctor}</h4>
                                    <p class="text-xs text-gray-600">Prescribed Medication</p>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Medication:</span>
                                    <span class="text-sm text-gray-900">${props.medication}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Dosage:</span>
                                    <span class="text-sm text-gray-900">${props.dosage}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Frequency:</span>
                                    <span class="text-sm text-gray-900">${props.frequency}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Duration:</span>
                                    <span class="text-sm text-gray-900">${props.duration}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Price:</span>
                                    <span class="text-sm text-gray-900">${props.price}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Refills:</span>
                                    <span class="text-sm text-gray-900">${props.refills_remaining}</span>
                                </div>
                            </div>

                            ${props.instructions ? `
                            <div>
                                <span class="text-sm font-medium text-gray-700">Instructions:</span>
                                <p class="text-sm text-gray-900 bg-gray-50 p-2 rounded mt-1">${props.instructions}</p>
                            </div>
                            ` : ''}

                            <div class="bg-green-50 border border-green-200 p-3 rounded-lg">
                                <div class="flex items-start space-x-2">
                                    <svg class="w-4 h-4 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                    <div>
                                        <h6 class="text-sm font-medium text-green-900">Get Your Medication</h6>
                                        <p class="text-xs text-green-800 mt-1">Visit our <a href="/patient/pharmacy" class="underline font-medium">online pharmacy</a> or pick up at any partnered pharmacy.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                }

                // Show modal with event details using the universal modal system
                if (typeof showModal === 'function') {
                    showModal({
                        title: modalTitle,
                        content: content,
                        size: 'large',
                        showCloseButton: true
                    });
                } else {
                    // Fallback to creating a simple modal if showModal is not available
                    createAppointmentModal(modalTitle, content);
                }
            },
            eventDidMount: function(info) {
                info.el.setAttribute('title', info.event.title);
            }
        });

        calendar.render();
    }
});

function getStatusClass(status) {
    switch(status) {
        case 'confirmed': return 'bg-green-100 text-green-800';
        case 'pending': return 'bg-yellow-100 text-yellow-800';
        case 'completed': return 'bg-blue-100 text-blue-800';
        case 'cancelled': return 'bg-red-100 text-red-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}

function createAppointmentModal(title, content) {
    // Create modal backdrop
    const backdrop = document.createElement('div');
    backdrop.className = 'fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4';
    backdrop.onclick = function(e) {
        if (e.target === backdrop) {
            document.body.removeChild(backdrop);
        }
    };

    // Create modal container
    const modal = document.createElement('div');
    modal.className = 'bg-white rounded-lg shadow-xl max-w-md w-full max-h-[80vh] overflow-y-auto';

    // Create modal content
    modal.innerHTML = `
        <div class="flex items-center justify-between p-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">${title}</h3>
            <button onclick="document.body.removeChild(this.closest('.fixed'))" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="p-4">
            ${content}
        </div>
        <div class="flex justify-end p-4 border-t border-gray-200">
            <button onclick="document.body.removeChild(this.closest('.fixed'))" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors text-sm">
                Close
            </button>
        </div>
    `;

    backdrop.appendChild(modal);
    document.body.appendChild(backdrop);

    // Prevent body scroll
    document.body.style.overflow = 'hidden';

    // Restore body scroll when modal is closed
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'childList') {
                mutation.removedNodes.forEach(function(node) {
                    if (node === backdrop) {
                        document.body.style.overflow = '';
                        observer.disconnect();
                    }
                });
            }
        });
    });
    observer.observe(document.body, { childList: true });
}
</script>
@endpush
