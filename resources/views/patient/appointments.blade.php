@extends('layouts.main')
@section('middle')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="  mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">My Appointments</h1>
                <p class="mt-2 text-gray-600">View and manage your medical appointments</p>
            </div>
            <button id="book-appointment-btn" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Book New Appointment
            </button>
        </div>

        <!-- My Health Overview -->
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
                        <p class="text-sm text-gray-600">Next Visits</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $upcomingAppointments ?? '0' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Scheduled ahead</p>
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
                        <p class="text-sm text-gray-600">Waiting Confirmation</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $pendingAppointments ?? '0' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Doctor's response needed</p>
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
                        <p class="text-xs text-gray-500 mt-1">Health checkups done</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">My Health Journey</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalAppointments ?? '0' }}</p>
                        <p class="text-xs text-gray-500 mt-1">All appointments</p>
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
                                <div class="flex-shrink-0 h-16 w-16">
                                    <div class="h-16 w-16 rounded-full bg-blue-100 flex items-center justify-center">
                                        <span class="text-lg font-medium text-blue-600">
                                            {{ substr($appointment->doctor_name ?? 'D', 0, 1) }}{{ substr(explode(' ', $appointment->doctor_name ?? 'R')[1] ?? 'R', 0, 1) }}
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-xl font-medium text-gray-900">Dr. {{ $appointment->doctor_name ?? 'N/A' }}</h3>
                                    <p class="text-gray-600">{{ $appointment->doctor_specialty ?? 'General Medicine' }}</p>
                                    <p class="text-sm text-gray-500">{{ $appointment->appointment_type ?? 'Consultation' }}</p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-8">
                                <div class="text-center">
                                    <p class="text-lg font-medium text-gray-900">{{ $appointment->appointment_date ?? 'N/A' }}</p>
                                    <p class="text-gray-600">{{ $appointment->appointment_time ?? 'N/A' }}</p>
                                </div>

                                <div class="text-center">
                                    <span class="px-4 py-2 text-sm font-medium rounded-full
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
                                    @if(in_array($appointment->status ?? 'pending', ['pending', 'confirmed']))
                                        <button onclick="cancelAppointment({{ json_encode($appointment) }})" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                            Cancel
                                        </button>
                                    @endif

                                    <button onclick="showInfo('Appointment Details', 'Appointment with <strong>{{ $appointment->doctor_name }}</strong><br><br>Specialty: {{ $appointment->doctor_specialty }}<br>Date: {{ $appointment->appointment_date }}<br>Time: {{ $appointment->appointment_time }}<br>Type: {{ $appointment->appointment_type }}<br>Status: {{ $appointment->status }}<br>Notes: {{ $appointment->notes }}')" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                        View Details
                                    </button>

                                    @if(($appointment->status ?? 'pending') === 'completed')
                                        <button onclick="showInfo('Medical Report', 'Medical reports and visit summaries will be available in a future update. Please contact your doctor for any medical records.')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                            View Report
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

                        @if(isset($appointment->symptoms) && !empty($appointment->symptoms))
                            <div class="mt-2">
                                <p class="text-sm text-gray-600"><strong>Symptoms:</strong> {{ $appointment->symptoms }}</p>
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
                    <p class="text-gray-600 mb-6">You don't have any appointments scheduled yet.</p>
                    <button id="book-first-appointment-btn" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                        Book Your First Appointment
                    </button>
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

<!-- Book Appointment Modal -->
<div id="appointment-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-medium text-gray-900">Book New Appointment</h3>
                <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="appointment-form" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Doctor *</label>
                    <select name="doctor_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Choose a doctor</option>
                        @foreach($doctors ?? [] as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->name }} - {{ $doctor->specialty }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Preferred Date *</label>
                        <input type="date" name="appointment_date" required min="{{ date('Y-m-d') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Preferred Time *</label>
                        <select name="appointment_time" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Select Time</option>
                            <option value="09:00">09:00 AM</option>
                            <option value="09:30">09:30 AM</option>
                            <option value="10:00">10:00 AM</option>
                            <option value="10:30">10:30 AM</option>
                            <option value="11:00">11:00 AM</option>
                            <option value="11:30">11:30 AM</option>
                            <option value="14:00">02:00 PM</option>
                            <option value="14:30">02:30 PM</option>
                            <option value="15:00">03:00 PM</option>
                            <option value="15:30">03:30 PM</option>
                            <option value="16:00">04:00 PM</option>
                            <option value="16:30">04:30 PM</option>
                            <option value="17:00">05:00 PM</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Appointment Type *</label>
                    <select name="appointment_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Select Type</option>
                        <option value="Consultation">Consultation</option>
                        <option value="Follow-up">Follow-up</option>
                        <option value="Check-up">Check-up</option>
                        <option value="Emergency">Emergency</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Symptoms or Reason for Visit</label>
                    <textarea name="symptoms" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Please describe your symptoms or reason for the visit..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Additional Notes</label>
                    <textarea name="notes" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Any additional information you'd like the doctor to know..."></textarea>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button" id="cancel-btn" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors">
                        Book Appointment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('appointment-modal');
    const bookBtn = document.getElementById('book-appointment-btn');
    const bookFirstBtn = document.getElementById('book-first-appointment-btn');
    const closeModal = document.getElementById('close-modal');
    const cancelBtn = document.getElementById('cancel-btn');
    const form = document.getElementById('appointment-form');

    // Open modal for booking appointment
    [bookBtn, bookFirstBtn].forEach(btn => {
        if (btn) {
            btn.addEventListener('click', () => {
                modal.classList.remove('hidden');
            });
        }
    });

    // Close modal
    [closeModal, cancelBtn].forEach(btn => {
        btn.addEventListener('click', () => {
            modal.classList.add('hidden');
            form.reset();
        });
    });

    // Close on outside click
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.add('hidden');
            form.reset();
        }
    });

    // Handle form submission
    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(form);

        try {
            const response = await fetch('{{ route("patient.appointments.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const result = await response.json();

            if (result.success) {
                showSuccess('Appointment Booked', result.message);
                modal.classList.add('hidden');
                form.reset();
                setTimeout(() => location.reload(), 1500);
            } else {
                showError('Error', result.message || 'Failed to book appointment.');
            }
        } catch (error) {
            console.error('Error:', error);
            showError('Error', 'An error occurred while booking the appointment.');
        }
    });
});

// Global function for cancelling appointments
function cancelAppointment(appointment) {
    showConfirm(
        'Cancel Appointment',
        `Are you sure you want to cancel your appointment with <strong>${appointment.doctor_name}</strong>?<br><br>Date: ${appointment.appointment_date}<br>Time: ${appointment.appointment_time}`,
        async function() {
            try {
                const response = await fetch(`/patient/appointments/${appointment.id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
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
    const appointmentCards = document.querySelectorAll('.bg-white.rounded-lg.shadow-sm.border.border-gray-200.p-6');

    appointmentCards.forEach(card => {
        const statusElement = card.querySelector('.px-3.py-1');
        const dateElement = card.querySelector('h3');

        if (!statusElement || !dateElement) return;

        const appointmentStatus = statusElement.textContent.toLowerCase().trim();
        const appointmentText = dateElement.textContent;
        const appointmentDate = appointmentText.match(/\d{4}-\d{2}-\d{2}/)?.[0] || '';

        const matchesStatus = !statusFilter || appointmentStatus.includes(statusFilter);
        const matchesDate = !dateFilter || appointmentDate.includes(dateFilter);

        if (matchesStatus && matchesDate) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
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
