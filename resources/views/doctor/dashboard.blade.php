@extends('layouts.main')
@section('middle')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="  mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Doctor Dashboard</h1>
            <p class="mt-2 text-gray-600">Welcome back, Dr. {{ auth()->user()->name }}! Here's your clinic overview.</p>
        </div>

        <!-- Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Active Patients -->
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">

                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Patients Under Care</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $myPatients ?? '0' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Active cases</p>
                    </div>
                </div>
            </div>

            <!-- Today's Schedule -->
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Today's Schedule</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $todayAppointments ?? '0' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Appointments booked</p>
                    </div>
                </div>
            </div>

            <!-- Waiting for Confirmation -->
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">

                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Need Confirmation</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $pendingAppointments ?? '0' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Pending requests</p>
                    </div>
                </div>
            </div>

            <!-- This Month's Activity -->
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">

                    <div class="ml-4">
                        <p class="text-sm text-gray-600">August Visits</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $monthlyAppointments ?? '0' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Total this month</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendar Section -->
        <div class="mb-8 bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">My Schedule Calendar</h3>
                <p class="text-sm text-gray-600">View your appointments and patient schedules in calendar format</p>
            </div>
            <div class="p-6">
                <div id="calendar" data-user-role="doctor"></div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Today's Schedule -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Today's Schedule</h3>
                </div>
                <div class="p-6">
                    @if(isset($todaySchedule) && count($todaySchedule) > 0)
                        <div class="space-y-4">
                            @foreach($todaySchedule as $appointment)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                                                <span class="text-sm font-medium text-purple-600">
                                                    {{ substr($appointment->patient_name ?? 'P', 0, 1) }}{{ substr(explode(' ', $appointment->patient_name ?? 'A')[1] ?? 'A', 0, 1) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <p class="font-medium text-gray-900">{{ $appointment->patient_name ?? 'N/A' }}</p>
                                            <p class="text-sm text-gray-600">{{ $appointment->appointment_type ?? 'Consultation' }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">{{ $appointment->time ?? 'N/A' }}</p>
                                        <span class="px-2 py-1 text-xs font-medium rounded-full
                                            {{ $appointment->status === 'completed' ? 'bg-green-100 text-green-800' :
                                               ($appointment->status === 'confirmed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ ucfirst($appointment->status ?? 'pending') }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-gray-500">No appointments scheduled for today</p>
                        </div>
                    @endif
                    <div class="mt-4">
                        <a href="{{ route('doctor.appointments') }}" class="text-purple-600 hover:text-purple-800 font-medium">View all appointments →</a>
                    </div>
                </div>
            </div>

            <!-- Recent Patients -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Recent Patients</h3>
                </div>
                <div class="p-6">
                    @if(isset($recentPatients) && count($recentPatients) > 0)
                        <div class="space-y-4">
                            @foreach($recentPatients as $patient)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                <span class="text-sm font-medium text-blue-600">
                                                    {{ substr($patient->name ?? 'P', 0, 1) }}{{ substr(explode(' ', $patient->name ?? 'A')[1] ?? 'A', 0, 1) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <p class="font-medium text-gray-900">{{ $patient->name ?? 'N/A' }}</p>
                                            <p class="text-sm text-gray-600">Age: {{ $patient->age ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-gray-600">Last visit:</p>
                                        <p class="text-sm font-medium text-gray-900">{{ $patient->last_visit ?? 'Never' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                            <p class="text-gray-500">No recent patients</p>
                        </div>
                    @endif
                    <div class="mt-4">
                        <a href="{{ route('doctor.patients') }}" class="text-purple-600 hover:text-purple-800 font-medium">View all patients →</a>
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
                    <a href="{{ route('doctor.appointments') }}" class="flex flex-col items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                        <svg class="w-8 h-8 text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span class="text-sm font-medium text-blue-900">View Appointments</span>
                    </a>

                    <a href="{{ route('doctor.patients') }}" class="flex flex-col items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                        <svg class="w-8 h-8 text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                        <span class="text-sm font-medium text-green-900">My Patients</span>
                    </a>

                    <a href="{{ route('doctor.profile') }}" class="flex flex-col items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                        <svg class="w-8 h-8 text-yellow-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span class="text-sm font-medium text-yellow-900">My Profile</span>
                    </a>

                    <a href="#" class="flex flex-col items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                        <svg class="w-8 h-8 text-purple-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span class="text-sm font-medium text-purple-900">Prescriptions</span>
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
    console.log('Doctor Calendar script loading...');
    const calendarEl = document.getElementById('calendar');
    console.log('Calendar element found:', calendarEl);

    if (calendarEl) {
        console.log('Initializing FullCalendar for doctor...');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'timeGridDay',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'timeGridDay,timeGridWeek,dayGridMonth'
            },
            height: 'auto',
            slotMinTime: '08:00:00',
            slotMaxTime: '18:00:00',
            allDaySlot: false,
            slotDuration: '00:30:00',
            events: function(fetchInfo, successCallback, failureCallback) {
                console.log('Fetching doctor calendar events...', fetchInfo);

                fetch('/calendar/events?start=' + fetchInfo.startStr + '&end=' + fetchInfo.endStr, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    }
                })
                .then(response => {
                    console.log('Doctor calendar response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Doctor calendar events received:', data);
                    successCallback(data);
                })
                .catch(error => {
                    console.error('Doctor calendar fetch error:', error);
                    failureCallback(error);
                });
            },
            eventClick: function(info) {
                const event = info.event;
                const props = event.extendedProps;

                let content = '';
                let modalTitle = '';

                if (props.type === 'appointment') {
                    modalTitle = `${event.title}`;
                    content = `
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">${props.patient}</h4>
                                        <p class="text-xs text-gray-600">Patient</p>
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
                                    <span class="text-sm font-medium text-gray-700">Patient Symptoms:</span>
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

                           
                        </div>
                    `;
                }

                // Show modal with event details using the universal modal system
                if (typeof showModal === 'function') {
                    showModal({
                        title: modalTitle,
                        content: content,
                        size: 'medium',
                        showCloseButton: true
                    });
                } else {
                    // Fallback to creating a simple modal if showModal is not available
                    createDoctorAppointmentModal(modalTitle, content);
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

function createDoctorAppointmentModal(title, content) {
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
            <button onclick="document.body.removeChild(this.closest('.fixed'))" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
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
