@extends('layouts.main')

@section('title', 'Calendar - Doctor Dashboard')

@section('content')
<div class="min-h-screen bg-gray-50 p-6">
    <div class="  mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">My Calendar</h1>
                <p class="text-gray-600 mt-2">View and manage your appointments</p>
            </div>
            
            <!-- Month Navigation -->
            <div class="flex items-center space-x-4">
                <a href="{{ route('doctor.calendar', ['month' => $prevMonth, 'year' => $prevYear]) }}" 
                   class="p-2 rounded-lg bg-white border border-gray-300 hover:bg-gray-50 transition-colors">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                
                <h2 class="text-xl font-semibold text-gray-900 min-w-[200px] text-center">
                    {{ $monthName }} {{ $year }}
                </h2>
                
                <a href="{{ route('doctor.calendar', ['month' => $nextMonth, 'year' => $nextYear]) }}" 
                   class="p-2 rounded-lg bg-white border border-gray-300 hover:bg-gray-50 transition-colors">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            
            <!-- Quick Actions -->
            <div class="flex space-x-3">
                <a href="{{ route('doctor.appointments') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    View All Appointments
                </a>
            </div>
        </div>

        <!-- FullCalendar Container -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div id="calendar"></div>
        </div>


        <!-- Event Details Modal -->
        <div id="event-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
            <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex justify-between items-center mb-4">
                        <h3 id="modal-title" class="text-lg font-medium text-gray-900"></h3>
                        <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div id="modal-content" class="mt-2"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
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
                            <div><strong class="text-gray-700">Patient:</strong><br><span class="text-blue-600">${props.patient}</span></div>
                            <div><strong class="text-gray-700">Type:</strong><br><span class="text-gray-600">${props.reason}</span></div>
                            ${props.patient_phone ? `<div><strong class="text-gray-700">Phone:</strong><br><span class="text-gray-600">${props.patient_phone}</span></div>` : ''}
                            ${props.location ? `<div><strong class="text-gray-700">Location:</strong><br><span class="text-gray-600">${props.location}</span></div>` : ''}
                        </div>

                        <div class="bg-gray-50 p-3 rounded-lg">
                            <strong class="text-gray-700">Status:</strong>
                            <span class="inline-block px-2 py-1 rounded-full text-xs font-medium ${getStatusClass(props.status)}">${props.status.toUpperCase()}</span>
                        </div>

                        ${props.symptoms ? `
                        <div>
                            <h4 class="font-medium text-gray-900 mb-2">Symptoms</h4>
                            <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded">${props.symptoms}</p>
                        </div>
                        ` : ''}

                        ${props.notes ? `
                        <div>
                            <h4 class="font-medium text-gray-900 mb-2">Notes</h4>
                            <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded">${props.notes}</p>
                        </div>
                        ` : ''}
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

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><strong class="text-gray-700">Patient:</strong><br><span class="text-blue-600">${props.patient}</span></div>
                            <div><strong class="text-gray-700">Medication:</strong><br><span class="text-gray-600">${props.medication}</span></div>
                            <div><strong class="text-gray-700">Dosage:</strong><br><span class="text-gray-600">${props.dosage}</span></div>
                            <div><strong class="text-gray-700">Frequency:</strong><br><span class="text-gray-600">${props.frequency}</span></div>
                        </div>

                        ${props.instructions ? `
                        <div>
                            <h4 class="font-medium text-gray-900 mb-2">Instructions</h4>
                            <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded">${props.instructions}</p>
                        </div>
                        ` : ''}
                    </div>
                `;
            }

            modalContent.innerHTML = content;
            modal.classList.remove('hidden');
        },
        eventDidMount: function(info) {
            // Add tooltip or additional styling if needed
        }
    });

    calendar.render();

    // Modal close functionality
    closeModal.addEventListener('click', function() {
        modal.classList.add('hidden');
    });

    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });

    // Helper function for status classes
    function getStatusClass(status) {
        switch(status) {
            case 'confirmed': return 'bg-green-100 text-green-800';
            case 'pending': return 'bg-yellow-100 text-yellow-800';
            case 'completed': return 'bg-blue-100 text-blue-800';
            case 'cancelled': return 'bg-red-100 text-red-800';
            default: return 'bg-gray-100 text-gray-800';
        }
    }
});
</script>
@endpush

@endsection
                            <!-- Day Number -->
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-sm font-medium {{ $isCurrentMonth ? ($isToday ? 'bg-purple-600 text-white px-2 py-1 rounded-full' : 'text-gray-900') : 'text-gray-400' }}">
                                    {{ $dayNumber }}
                                </span>
                                @if($isCurrentMonth && $dayAppointments->count() > 0)
                                    <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded-full">
                                        {{ $dayAppointments->count() }}
                                    </span>
                                @endif
                            </div>

                            <!-- Appointments -->
                            @if($isCurrentMonth && $dayAppointments->count() > 0)
                                <div class="space-y-1">
                                    @foreach($dayAppointments->take(3) as $appointment)
                                        <div class="text-xs p-2 rounded cursor-pointer transition-colors
                                            {{ $appointment['status'] === 'confirmed' ? 'bg-green-100 text-green-800 hover:bg-green-200' : '' }}
                                            {{ $appointment['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200' : '' }}
                                            {{ $appointment['status'] === 'completed' ? 'bg-blue-100 text-blue-800 hover:bg-blue-200' : '' }}
                                            {{ $appointment['status'] === 'cancelled' ? 'bg-red-100 text-red-800 hover:bg-red-200' : '' }}"
                                            onclick="showAppointmentDetails({{ json_encode($appointment) }})">
                                            <div class="font-medium truncate">{{ $appointment['appointment_time'] }}</div>
                                            <div class="truncate">{{ $appointment['patient_name'] }}</div>
                                            <div class="truncate opacity-75">{{ $appointment['appointment_type'] }}</div>
                                        </div>
                                    @endforeach
                                    
                                    @if($dayAppointments->count() > 3)
                                        <div class="text-xs text-gray-500 text-center py-1">
                                            +{{ $dayAppointments->count() - 3 }} more
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endfor
                    
                    @if ($currentDay > $daysInMonth && $week < 5)
                        @break
                    @endif
                @endfor
            </div>
        </div>

        <!-- Legend -->
        <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Appointment Status Legend</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="flex items-center space-x-2">
                    <div class="w-4 h-4 bg-yellow-100 border border-yellow-200 rounded"></div>
                    <span class="text-sm text-gray-700">Pending</span>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-4 h-4 bg-green-100 border border-green-200 rounded"></div>
                    <span class="text-sm text-gray-700">Confirmed</span>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-4 h-4 bg-blue-100 border border-blue-200 rounded"></div>
                    <span class="text-sm text-gray-700">Completed</span>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-4 h-4 bg-red-100 border border-red-200 rounded"></div>
                    <span class="text-sm text-gray-700">Cancelled</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showAppointmentDetails(appointment) {
    const statusColors = {
        'pending': 'text-yellow-600',
        'confirmed': 'text-green-600', 
        'completed': 'text-blue-600',
        'cancelled': 'text-red-600'
    };
    
    const statusColor = statusColors[appointment.status] || 'text-gray-600';
    
    showModal({
        title: 'Appointment Details',
        content: `
            <div class="space-y-4">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-medium text-gray-900 mb-3">Patient Information</h4>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-600">Name:</span>
                            <span class="font-medium ml-2">${appointment.patient_name}</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Phone:</span>
                            <span class="font-medium ml-2">${appointment.patient_phone}</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Age:</span>
                            <span class="font-medium ml-2">${appointment.patient_age}</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Gender:</span>
                            <span class="font-medium ml-2">${appointment.patient_gender}</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-purple-50 p-4 rounded-lg">
                    <h4 class="font-medium text-gray-900 mb-3">Appointment Information</h4>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-600">Date:</span>
                            <span class="font-medium ml-2">${appointment.appointment_date}</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Time:</span>
                            <span class="font-medium ml-2">${appointment.appointment_time}</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Type:</span>
                            <span class="font-medium ml-2">${appointment.appointment_type}</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Status:</span>
                            <span class="font-medium ml-2 ${statusColor}">${appointment.status.charAt(0).toUpperCase() + appointment.status.slice(1)}</span>
                        </div>
                    </div>
                </div>
                
                ${appointment.symptoms ? `
                <div>
                    <h4 class="font-medium text-gray-900 mb-2">Symptoms</h4>
                    <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded">${appointment.symptoms}</p>
                </div>
                ` : ''}
                
                ${appointment.notes ? `
                <div>
                    <h4 class="font-medium text-gray-900 mb-2">Notes</h4>
                    <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded">${appointment.notes}</p>
                </div>
                ` : ''}
            </div>
        `,
        type: 'info',
        showCancel: false,
        confirmText: 'Close'
    });
}
</script>

@endsection
