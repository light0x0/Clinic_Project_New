@extends('layouts.main')
@section('middle')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="  mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">My Patients</h1>
                <p class="mt-2 text-gray-600">Manage and view all your assigned patients</p>
            </div>
            <button id="add-patient-btn" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Add New Patient
            </button>
        </div>

        <!-- Search and Filter -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
            <div class="p-6">
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <input type="text" id="search-input" placeholder="Search patients..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                    <div class="flex gap-2">
                        <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option>All Status</option>
                            <option>Active</option>
                            <option>Inactive</option>
                        </select>
                        <select id="age-filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">All Ages</option>
                            <option value="0-18">0-18</option>
                            <option value="19-35">19-35</option>
                            <option value="36-60">36-60</option>
                            <option value="60+">60+</option>
                        </select>
                        <button onclick="filterPatients()" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg font-medium transition-colors">
                            Filter
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Patients Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @if(isset($patients) && count($patients) > 0)
                @foreach($patients as $patient)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <div class="flex-shrink-0 h-16 w-16">
                                    <div class="h-16 w-16 rounded-full bg-blue-100 flex items-center justify-center">
                                        <span class="text-xl font-medium text-blue-600">
                                            {{ substr($patient->name ?? 'P', 0, 1) }}{{ substr(explode(' ', $patient->name ?? 'A')[1] ?? 'A', 0, 1) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">{{ $patient->name ?? 'N/A' }}</h3>
                                    <p class="text-sm text-gray-600">Age: {{ $patient->age ?? 'N/A' }} • {{ $patient->gender ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <div class="space-y-2 mb-4">
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $patient->email ?? 'N/A' }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    {{ $patient->phone ?? 'N/A' }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Last visit: {{ $patient->last_visit ?? 'Never' }}
                                </div>
                            </div>

                            <div class="flex items-center justify-between mb-4">
                                <span class="px-2 py-1 text-xs font-medium rounded-full
                                    {{ ($patient->status ?? 'active') === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($patient->status ?? 'active') }}
                                </span>
                                <div class="text-sm text-gray-600">
                                    <span class="font-medium">{{ $patient->visits_count ?? '0' }}</span> visits
                                </div>
                            </div>

                            @if(isset($patient->conditions) && !empty($patient->conditions))
                                <div class="mb-4">
                                    <p class="text-xs font-medium text-gray-500 mb-2">CONDITIONS</p>
                                    <div class="flex flex-wrap gap-1">
                                        @foreach(explode(',', $patient->conditions) as $condition)
                                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded">{{ trim($condition) }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="flex space-x-2">
                                <button onclick="showInfo('Patient Details', '<strong>{{ $patient->name }}</strong><br><br>Age: {{ $patient->age }}<br>Gender: {{ $patient->gender }}<br>Email: {{ $patient->email }}<br>Phone: {{ $patient->phone }}<br>Last Visit: {{ $patient->last_visit }}<br>Total Visits: {{ $patient->visits_count }}')" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                                    View Details
                                </button>
                                <button onclick="scheduleAppointment({{ json_encode($patient) }})" class="px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                    Schedule
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-span-full">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No patients assigned</h3>
                        <p class="text-gray-600 mb-6">You don't have any patients assigned to you yet.</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if(isset($patients) && method_exists($patients, 'links'))
            <div class="mt-8">
                {{ $patients->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add Patient Modal -->
<div id="add-patient-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-medium text-gray-900">Add New Patient</h3>
                <button id="close-patient-modal" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="add-patient-form" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input type="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Age *</label>
                        <input type="number" name="age" required min="1" max="120" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Gender *</label>
                        <select name="gender" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone *</label>
                        <input type="tel" name="phone" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                    <textarea name="address" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Blood Type</label>
                        <select name="blood_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Select Blood Type</option>
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Height (cm)</label>
                        <input type="number" name="height" min="50" max="250" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Weight (kg)</label>
                        <input type="number" name="weight" min="20" max="300" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Emergency Contact Name</label>
                        <input type="text" name="emergency_contact_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Emergency Contact Phone</label>
                        <input type="tel" name="emergency_contact_phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Allergies</label>
                    <textarea name="allergies" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="List any known allergies..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Medical Conditions</label>
                    <textarea name="medical_conditions" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="List any existing medical conditions..."></textarea>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button" id="cancel-patient-btn" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors">
                        Add Patient
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('add-patient-modal');
    const addPatientBtn = document.getElementById('add-patient-btn');
    const closeModal = document.getElementById('close-patient-modal');
    const cancelBtn = document.getElementById('cancel-patient-btn');
    const form = document.getElementById('add-patient-form');

    // Open modal
    addPatientBtn.addEventListener('click', () => {
        modal.classList.remove('hidden');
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
            const response = await fetch('{{ route("doctor.patients.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const result = await response.json();

            if (result.success) {
                showSuccess('Patient Added', 'Patient has been successfully added to your list!');
                modal.classList.add('hidden');
                form.reset();
                // Optionally reload the page or update the table
                setTimeout(() => location.reload(), 1500);
            } else {
                showError('Error', 'Failed to add patient. Please try again.');
            }
        } catch (error) {
            console.error('Error:', error);
            showError('Error', 'An error occurred while adding the patient.');
        }
    });

    // Search and filter functionality
    const searchInput = document.getElementById('search-input');
    const ageFilter = document.getElementById('age-filter');

    if (searchInput) searchInput.addEventListener('input', filterPatients);
    if (ageFilter) ageFilter.addEventListener('change', filterPatients);
});

// Filter patients function
function filterPatients() {
    const searchTerm = document.getElementById('search-input').value.toLowerCase();
    const ageFilter = document.getElementById('age-filter').value;
    const patientCards = document.querySelectorAll('.bg-white.rounded-lg.shadow-sm.p-6.border');

    patientCards.forEach(card => {
        const nameElement = card.querySelector('h3');
        const ageElement = card.querySelector('p:nth-child(2)');

        if (!nameElement || !ageElement) return;

        const patientName = nameElement.textContent.toLowerCase();
        const patientAge = parseInt(ageElement.textContent.match(/\d+/)?.[0] || '0');

        const matchesSearch = patientName.includes(searchTerm);
        let matchesAge = true;

        if (ageFilter) {
            switch (ageFilter) {
                case '0-18':
                    matchesAge = patientAge >= 0 && patientAge <= 18;
                    break;
                case '19-35':
                    matchesAge = patientAge >= 19 && patientAge <= 35;
                    break;
                case '36-60':
                    matchesAge = patientAge >= 36 && patientAge <= 60;
                    break;
                case '60+':
                    matchesAge = patientAge > 60;
                    break;
            }
        }

        if (matchesSearch && matchesAge) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}

// Schedule appointment function
function scheduleAppointment(patient) {
    showModal({
        title: 'Schedule Appointment for ' + patient.name,
        content: `
            <form id="schedule-appointment-form" class="space-y-4">
                <input type="hidden" id="patient-id" value="${patient.id}">

                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-medium text-gray-900 mb-2">Patient Information</h4>
                    <p class="text-sm text-gray-600">Name: <strong>${patient.name}</strong></p>
                    <p class="text-sm text-gray-600">Age: <strong>${patient.age}</strong></p>
                    <p class="text-sm text-gray-600">Gender: <strong>${patient.gender}</strong></p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Appointment Date *</label>
                        <input type="date" id="appointment-date" required min="${new Date().toISOString().split('T')[0]}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Appointment Time *</label>
                        <select id="appointment-time" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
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
                    <select id="appointment-type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Select Type</option>
                        <option value="Consultation">Consultation</option>
                        <option value="Follow-up">Follow-up</option>
                        <option value="Check-up">Check-up</option>
                        <option value="Treatment">Treatment</option>
                        <option value="Emergency">Emergency</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Symptoms or Reason</label>
                    <textarea id="symptoms" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Describe symptoms or reason for appointment..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea id="notes" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Additional notes or instructions..."></textarea>
                </div>
            </form>
        `,
        type: 'confirm',
        showCancel: true,
        confirmText: 'Schedule Appointment',
        onConfirm: async function() {
            const formData = new FormData();
            formData.append('patient_id', document.getElementById('patient-id').value);
            formData.append('appointment_date', document.getElementById('appointment-date').value);
            formData.append('appointment_time', document.getElementById('appointment-time').value);
            formData.append('appointment_type', document.getElementById('appointment-type').value);
            formData.append('symptoms', document.getElementById('symptoms').value);
            formData.append('notes', document.getElementById('notes').value);

            try {
                const response = await fetch('{{ route("doctor.appointments.store") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showSuccess('Appointment Scheduled', result.message);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showError('Error', result.message || 'Failed to schedule appointment.');
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Error', 'An error occurred while scheduling the appointment.');
            }
        }
    });
}
</script>

@endsection
