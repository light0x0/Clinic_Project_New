@extends('layouts.main')
@section('middle')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="  mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">My Appointments</h1>
            <p class="mt-2 text-gray-600">View and manage your scheduled appointments</p>
        </div>

        <!-- Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Today's Schedule</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $todayAppointments ?? '0' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Appointments today</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Awaiting Response</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $pendingAppointments ?? '0' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Need confirmation</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Visits Completed</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $completedAppointments ?? '0' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Finished sessions</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">This Week's Load</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $weeklyAppointments ?? '0' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Weekly appointments</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter and Search -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
            <div class="p-6">
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <input type="text" placeholder="Search appointments..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                    <div class="flex gap-2">
                        <select id="status-filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <input type="date" id="date-filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <button onclick="filterAppointments()" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg font-medium transition-colors">
                            Filter
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Appointments List -->
        <div class="space-y-4">
            @if(isset($appointments) && count($appointments) > 0)
                @foreach($appointments as $appointment)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0 h-12 w-12">
                                    <div class="h-12 w-12 rounded-full bg-purple-100 flex items-center justify-center">
                                        <span class="text-sm font-medium text-purple-600">
                                            {{ substr($appointment->patient_name ?? 'P', 0, 1) }}{{ substr(explode(' ', $appointment->patient_name ?? 'A')[1] ?? 'A', 0, 1) }}
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-lg font-medium text-gray-900">{{ $appointment->patient_name ?? 'N/A' }}</h3>
                                    <p class="text-sm text-gray-600">{{ $appointment->appointment_type ?? 'Consultation' }}</p>
                                    <p class="text-sm text-gray-500">{{ $appointment->patient_phone ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-6">
                                <div class="text-center">
                                    <p class="text-sm font-medium text-gray-900">{{ $appointment->appointment_date ?? 'N/A' }}</p>
                                    <p class="text-sm text-gray-600">{{ $appointment->appointment_time ?? 'N/A' }}</p>
                                </div>

                                <div class="text-center">
                                    <span class="px-3 py-1 text-sm font-medium rounded-full
                                        @switch($appointment->status ?? 'pending')
                                            @case('completed') bg-green-100 text-green-800 @break
                                            @case('confirmed') bg-blue-100 text-blue-800 @break
                                            @case('cancelled') bg-red-100 text-red-800 @break
                                            @default bg-yellow-100 text-yellow-800
                                        @endswitch">
                                        {{ ucfirst($appointment->status ?? 'pending') }}
                                    </span>
                                </div>

                                <div class="flex space-x-2">
                                    @if(($appointment->status ?? 'pending') === 'pending')
                                        <button onclick="confirmAppointment({{ json_encode($appointment) }})" class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                                            Confirm
                                        </button>
                                    @endif

                                    @if(($appointment->status ?? 'pending') === 'confirmed')
                                        <button onclick="completeAppointment({{ json_encode($appointment) }})" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                                            Complete
                                        </button>
                                    @endif

                                    <button onclick="showInfo('Appointment Details', '<strong>{{ $appointment->patient_name }}</strong><br><br>Date: {{ $appointment->appointment_date }}<br>Time: {{ $appointment->appointment_time }}<br>Type: {{ $appointment->appointment_type }}<br>Status: {{ $appointment->status }}<br>Notes: {{ $appointment->notes }}<br>Symptoms: {{ $appointment->symptoms }}')" class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                                        View
                                    </button>

                                    @if(in_array($appointment->status ?? 'pending', ['pending', 'confirmed']))
                                        <button onclick="cancelDoctorAppointment({{ json_encode($appointment) }})" class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                                            Cancel
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if(isset($appointment->notes) && !empty($appointment->notes))
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <p class="text-sm text-gray-600"><strong>Notes:</strong> {{ $appointment->notes }}</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No appointments found</h3>
                    <p class="text-gray-600">You don't have any appointments scheduled.</p>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if(isset($appointments) && method_exists($appointments, 'links'))
            <div class="mt-8">
                {{ $appointments->links() }}
            </div>
        @endif
    </div>
</div>

<script>
// Global functions for appointment status updates
function confirmAppointment(appointment) {
    showConfirm(
        'Confirm Appointment',
        `Confirm appointment for <strong>${appointment.patient_name}</strong>?<br><br>Date: ${appointment.appointment_date}<br>Time: ${appointment.appointment_time}`,
        async function() {
            try {
                const formData = new FormData();
                formData.append('_method', 'PUT');

                const response = await fetch(`/doctor/appointments/${appointment.id}/confirm`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showSuccess('Appointment Confirmed', result.message);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showError('Error', result.message || 'Failed to confirm appointment.');
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Error', 'An error occurred while confirming the appointment.');
            }
        }
    );
}

function completeAppointment(appointment) {
    showConfirm(
        'Complete Appointment',
        `Mark appointment with <strong>${appointment.patient_name}</strong> as completed?<br><br>Date: ${appointment.appointment_date}<br>Time: ${appointment.appointment_time}`,
        async function() {
            try {
                const formData = new FormData();
                formData.append('_method', 'PUT');

                const response = await fetch(`/doctor/appointments/${appointment.id}/complete`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showSuccess('Appointment Completed', result.message);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showError('Error', result.message || 'Failed to complete appointment.');
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Error', 'An error occurred while completing the appointment.');
            }
        }
    );
}

function cancelDoctorAppointment(appointment) {
    showConfirm(
        'Cancel Appointment',
        `Are you sure you want to cancel the appointment with <strong>${appointment.patient_name}</strong>?<br><br>Date: ${appointment.appointment_date}<br>Time: ${appointment.appointment_time}`,
        async function() {
            try {
                const formData = new FormData();
                formData.append('_method', 'PUT');

                const response = await fetch(`/doctor/appointments/${appointment.id}/cancel`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showSuccess('Appointment Cancelled', result.message);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showError('Error', result.message || 'Failed to cancel appointment.');
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Error', 'An error occurred while cancelling the appointment.');
            }
        }
    );
}

// Filter appointments function
function filterAppointments() {
    const statusFilter = document.getElementById('status-filter').value.toLowerCase();
    const dateFilter = document.getElementById('date-filter').value;
    const rows = document.querySelectorAll('tbody tr');

    rows.forEach(row => {
        const statusElement = row.querySelector('.px-3.py-1');
        const dateElement = row.querySelector('td:nth-child(3)');

        if (!statusElement || !dateElement) return;

        const appointmentStatus = statusElement.textContent.toLowerCase().trim();
        const appointmentDate = dateElement.textContent.trim();

        const matchesStatus = !statusFilter || appointmentStatus.includes(statusFilter);
        const matchesDate = !dateFilter || appointmentDate.includes(dateFilter);

        if (matchesStatus && matchesDate) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Add event listeners for real-time filtering
document.addEventListener('DOMContentLoaded', function() {
    const statusFilter = document.getElementById('status-filter');
    const dateFilter = document.getElementById('date-filter');

    if (statusFilter) statusFilter.addEventListener('change', filterAppointments);
    if (dateFilter) dateFilter.addEventListener('change', filterAppointments);
});
</script>

@endsection
