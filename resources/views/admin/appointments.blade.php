@extends('layouts.main')
@section('middle')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="  mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Appointment Management</h1>
                <p class="mt-2 text-gray-600">View and manage all clinic appointments</p>
            </div>
            <div class="flex space-x-3">
                <div class="relative">
                    <button id="export-appointments-btn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div id="export-appointments-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-10 border border-gray-200">
                        <div class="py-1">
                            <a href="{{ route('admin.export.appointments-pdf') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <svg class="w-4 h-4 mr-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                Export Appointments (PDF)
                            </a>
                        </div>
                    </div>
                </div>
                <button id="schedule-appointment-btn" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    Schedule Appointment
                </button>
            </div>
        </div>

        <!-- Stats Cards -->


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

        <!-- Appointments Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @if(isset($appointments) && count($appointments) > 0)
                @foreach($appointments as $appointment)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-16 w-16">
                                        <div class="h-16 w-16 rounded-full bg-purple-100 flex items-center justify-center">
                                            <span class="text-xl font-medium text-purple-600">
                                                {{ substr($appointment->patient_name ?? 'P', 0, 1) }}{{ substr(explode(' ', $appointment->patient_name ?? 'A')[1] ?? 'A', 0, 1) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-900">{{ $appointment->patient_name ?? 'N/A' }}</h3>
                                        <p class="text-sm text-gray-600">{{ $appointment->patient_phone ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <span class="px-2 py-1 text-xs font-medium rounded-full
                                    @switch($appointment->status ?? 'pending')
                                        @case('completed') bg-green-100 text-green-800 @break
                                        @case('confirmed') bg-blue-100 text-blue-800 @break
                                        @case('cancelled') bg-red-100 text-red-800 @break
                                        @default bg-yellow-100 text-yellow-800
                                    @endswitch">
                                    {{ ucfirst($appointment->status ?? 'pending') }}
                                </span>
                            </div>

                            <div class="space-y-2 mb-4">
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Dr. {{ $appointment->doctor_name ?? 'N/A' }} - {{ $appointment->doctor_specialty ?? 'General' }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $appointment->appointment_date ?? 'N/A' }} at {{ $appointment->appointment_time ?? 'N/A' }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Type: {{ $appointment->appointment_type ?? 'Consultation' }}
                                </div>
                            </div>

                            <div class="flex space-x-2">
                                <button onclick="showInfo('Appointment Details', '<strong>{{ $appointment->patient_name }}</strong> with <strong>{{ $appointment->doctor_name }}</strong><br><br>Date: {{ $appointment->appointment_date }}<br>Time: {{ $appointment->appointment_time }}<br>Type: {{ $appointment->appointment_type }}<br>Status: {{ $appointment->status }}')" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                                    View Details
                                </button>
                                <button onclick="editAppointment({{ json_encode($appointment) }})" class="px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                    Edit
                                </button>
                                <button onclick="cancelAppointment({{ json_encode($appointment) }})" class="px-3 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition-colors">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-span-full">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No appointments found</h3>
                        <p class="text-gray-600 mb-6">Schedule your first appointment to get started.</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if(isset($appointments) && method_exists($appointments, 'links'))
            <div class="mt-6 flex justify-center">
                {{ $appointments->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Schedule/Edit Appointment Modal -->
<div id="appointment-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-6">
                <h3 id="modal-title" class="text-lg font-medium text-gray-900">Schedule Appointment</h3>
                <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="appointment-form" class="space-y-6">
                @csrf
                <input type="hidden" id="appointment-id" name="appointment_id">
                <input type="hidden" id="form-method" name="_method" value="POST">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Patient *</label>
                        <select id="patient-select" name="patient_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Select Patient</option>
                            @foreach($patients ?? [] as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Doctor *</label>
                        <select id="doctor-select" name="doctor_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Select Doctor</option>
                            @foreach($doctors ?? [] as $doctor)
                                <option value="{{ $doctor->id }}">{{ $doctor->name }} ({{ $doctor->specialty }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date *</label>
                        <input type="date" id="appointment-date" name="appointment_date" required min="{{ date('Y-m-d') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Time *</label>
                        <select id="appointment-time" name="appointment_time" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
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

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Appointment Type *</label>
                        <select id="appointment-type" name="appointment_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Select Type</option>
                            <option value="Consultation">Consultation</option>
                            <option value="Follow-up">Follow-up</option>
                            <option value="Check-up">Check-up</option>
                            <option value="Emergency">Emergency</option>
                            <option value="Surgery">Surgery</option>
                            <option value="Therapy">Therapy</option>
                        </select>
                    </div>

                    <div id="status-field" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="appointment-status" name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Symptoms</label>
                    <textarea id="appointment-symptoms" name="symptoms" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Describe symptoms or reason for visit..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea id="appointment-notes" name="notes" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Additional notes..."></textarea>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button" id="cancel-btn" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">
                        Cancel
                    </button>
                    <button type="submit" id="submit-btn" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors">
                        Schedule Appointment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('appointment-modal');
    const scheduleBtn = document.getElementById('schedule-appointment-btn');
    const closeModal = document.getElementById('close-modal');
    const cancelBtn = document.getElementById('cancel-btn');
    const form = document.getElementById('appointment-form');
    const modalTitle = document.getElementById('modal-title');
    const submitBtn = document.getElementById('submit-btn');
    const statusField = document.getElementById('status-field');

    // Open modal for scheduling new appointment
    scheduleBtn.addEventListener('click', () => {
        resetForm();
        modalTitle.textContent = 'Schedule Appointment';
        submitBtn.textContent = 'Schedule Appointment';
        document.getElementById('form-method').value = 'POST';
        statusField.classList.add('hidden');
        modal.classList.remove('hidden');
    });

    // Close modal
    [closeModal, cancelBtn].forEach(btn => {
        btn.addEventListener('click', () => {
            modal.classList.add('hidden');
            resetForm();
        });
    });

    // Close on outside click
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.add('hidden');
            resetForm();
        }
    });

    // Handle form submission
    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(form);
        const appointmentId = document.getElementById('appointment-id').value;
        const method = document.getElementById('form-method').value;

        let url = '{{ route("admin.appointments.store") }}';
        let fetchOptions = {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        };

        if (method === 'PUT') {
            url = `/admin/appointments/${appointmentId}`;
            formData.append('_method', 'PUT');
        }

        try {
            const response = await fetch(url, fetchOptions);
            const result = await response.json();

            if (result.success) {
                showSuccess(method === 'POST' ? 'Appointment Scheduled' : 'Appointment Updated', result.message);
                modal.classList.add('hidden');
                resetForm();
                setTimeout(() => location.reload(), 1500);
            } else {
                showError('Error', result.message || 'An error occurred.');
            }
        } catch (error) {
            console.error('Error:', error);
            showError('Error', 'An error occurred while processing the request.');
        }
    });

    function resetForm() {
        form.reset();
        document.getElementById('appointment-id').value = '';
        document.getElementById('form-method').value = 'POST';
        statusField.classList.add('hidden');
    }
});

// Global functions for edit and cancel
function editAppointment(appointment) {
    const modal = document.getElementById('appointment-modal');
    const modalTitle = document.getElementById('modal-title');
    const submitBtn = document.getElementById('submit-btn');
    const statusField = document.getElementById('status-field');

    // Populate form fields
    document.getElementById('appointment-id').value = appointment.id;
    document.getElementById('patient-select').value = appointment.patient_id;
    document.getElementById('doctor-select').value = appointment.doctor_id;
    document.getElementById('appointment-date').value = appointment.appointment_date;
    document.getElementById('appointment-time').value = appointment.appointment_time;
    document.getElementById('appointment-type').value = appointment.appointment_type;
    document.getElementById('appointment-status').value = appointment.status;
    document.getElementById('appointment-symptoms').value = appointment.symptoms || '';
    document.getElementById('appointment-notes').value = appointment.notes || '';

    // Update modal
    modalTitle.textContent = 'Edit Appointment';
    submitBtn.textContent = 'Update Appointment';
    document.getElementById('form-method').value = 'PUT';
    statusField.classList.remove('hidden');

    modal.classList.remove('hidden');
}

function cancelAppointment(appointment) {
    showConfirm(
        'Cancel Appointment',
        `Are you sure you want to cancel the appointment for <strong>${appointment.patient_name}</strong> with <strong>${appointment.doctor_name}</strong>?<br><br>Date: ${appointment.appointment_date}<br>Time: ${appointment.appointment_time}`,
        async function() {
            try {
                const response = await fetch(`/admin/appointments/${appointment.id}`, {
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

    // Export dropdown functionality
    const exportBtn = document.getElementById('export-appointments-btn');
    const exportDropdown = document.getElementById('export-appointments-dropdown');

    if (exportBtn && exportDropdown) {
        exportBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            exportDropdown.classList.toggle('hidden');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!exportBtn.contains(e.target) && !exportDropdown.contains(e.target)) {
                exportDropdown.classList.add('hidden');
            }
        });
    }
});
</script>

@endsection
