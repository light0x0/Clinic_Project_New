@extends('layouts.main')
@section('middle')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="  mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Patient Management</h1>
                <p class="mt-2 text-gray-600">Manage all patients in your clinic</p>
            </div>
            <div class="flex space-x-3">
                <div class="relative">
                    <button id="export-dropdown-btn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export Data
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div id="export-dropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-md shadow-lg z-10 border border-gray-200">
                        <div class="py-1">
                            <a href="{{ route('admin.export.all-patients-pdf') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <svg class="w-4 h-4 mr-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                Export All Patients (PDF)
                            </a>

                        </div>
                    </div>
                </div>
                <button id="add-patient-btn" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    Add New Patient
                </button>
            </div>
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
                        <select id="status-filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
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
                                    <div class="h-16 w-16 rounded-full bg-purple-100 flex items-center justify-center">
                                        <span class="text-xl font-medium text-purple-600">
                                            {{ substr($patient->name ?? 'P', 0, 1) }}{{ substr(explode(' ', $patient->name ?? 'A')[1] ?? 'A', 0, 1) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">{{ $patient->name ?? 'N/A' }}</h3>
                                    <p class="text-sm text-gray-600">ID: {{ $patient->patient_id ?? 'N/A' }}</p>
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
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0h6m-6 0l-2 13a2 2 0 002 2h6a2 2 0 002-2L16 7m-6 0V5"></path>
                                    </svg>
                                    Age: {{ $patient->age ?? 'N/A' }} | Last Visit: {{ $patient->last_visit ?? 'Never' }}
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

                            <div class="flex space-x-2">
                                <button onclick="showInfo('Patient Details', 'Viewing details for <strong>{{ $patient->name }}</strong><br><br>Patient ID: {{ $patient->patient_id }}<br>Email: {{ $patient->email }}<br>Phone: {{ $patient->phone }}<br>Age: {{ $patient->age }}<br>Gender: {{ $patient->gender }}<br>Blood Type: {{ $patient->blood_type }}<br>Last Visit: {{ $patient->last_visit }}')" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                                    View Details
                                </button>
                                <button onclick="editPatient({
                                    id: {{ $patient->id }},
                                    name: '{{ addslashes($patient->name) }}',
                                    email: '{{ addslashes($patient->email) }}',
                                    phone: '{{ $patient->phone ?? '' }}',
                                    age: {{ $patient->age ?? 'null' }},
                                    gender: '{{ $patient->gender ?? '' }}',
                                    address: '{{ addslashes($patient->address ?? '') }}',
                                    blood_type: '{{ $patient->blood_type ?? '' }}',
                                    height: {{ $patient->height ?? 'null' }},
                                    weight: {{ $patient->weight ?? 'null' }},
                                    emergency_contact_name: '{{ addslashes($patient->emergency_contact_name ?? '') }}',
                                    emergency_contact_phone: '{{ $patient->emergency_contact_phone ?? '' }}',
                                    allergies: '{{ addslashes($patient->allergies ?? '') }}',
                                    medical_conditions: '{{ addslashes($patient->medical_conditions ?? '') }}'
                                })" class="px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                    Edit
                                </button>
                                <a href="{{ route('admin.export.patient-history-pdf', $patient->id) }}" class="px-3 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium transition-colors">
                                    Export
                                </a>
                                <button onclick="deletePatient({{ $patient->id }}, '{{ $patient->name }}')" class="px-3 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition-colors">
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No patients found</h3>
                        <p class="text-gray-600 mb-6">Get started by adding your first patient.</p>
                        <button id="add-first-patient-btn" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                            Add First Patient
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Add/Edit Patient Modal -->
<div id="patient-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-6">
                <h3 id="modal-title" class="text-lg font-medium text-gray-900">Add New Patient</h3>
                <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="patient-form" class="space-y-6">
                @csrf
                <input type="hidden" id="patient-id" name="patient_id">
                <input type="hidden" id="form-method" name="_method" value="POST">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input type="text" id="patient-name" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input type="email" id="patient-email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Age *</label>
                        <input type="number" id="patient-age" name="age" required min="1" max="120" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Gender *</label>
                        <select id="patient-gender" name="gender" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone *</label>
                        <input type="tel" id="patient-phone" name="phone" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                    <textarea id="patient-address" name="address" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Blood Type</label>
                        <select id="patient-blood-type" name="blood_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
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
                        <input type="number" id="patient-height" name="height" min="50" max="250" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Weight (kg)</label>
                        <input type="number" id="patient-weight" name="weight" min="20" max="300" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Emergency Contact Name</label>
                        <input type="text" id="patient-emergency-name" name="emergency_contact_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Emergency Contact Phone</label>
                        <input type="tel" id="patient-emergency-phone" name="emergency_contact_phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Allergies</label>
                    <textarea id="patient-allergies" name="allergies" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="List any known allergies..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Medical Conditions</label>
                    <textarea id="patient-conditions" name="medical_conditions" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="List any existing medical conditions..."></textarea>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button" id="cancel-btn" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">
                        Cancel
                    </button>
                    <button type="submit" id="submit-btn" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors">
                        Add Patient
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('patient-modal');
    const addPatientBtn = document.getElementById('add-patient-btn');
    const closeModal = document.getElementById('close-modal');
    const cancelBtn = document.getElementById('cancel-btn');
    const form = document.getElementById('patient-form');
    const modalTitle = document.getElementById('modal-title');
    const submitBtn = document.getElementById('submit-btn');

    // Export dropdown functionality
    const exportDropdownBtn = document.getElementById('export-dropdown-btn');
    const exportDropdown = document.getElementById('export-dropdown');

    exportDropdownBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        exportDropdown.classList.toggle('hidden');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!exportDropdownBtn.contains(e.target) && !exportDropdown.contains(e.target)) {
            exportDropdown.classList.add('hidden');
        }


    });

    // Open modal for adding new patient
    addPatientBtn.addEventListener('click', () => {
        resetForm();
        modalTitle.textContent = 'Add New Patient';
        submitBtn.textContent = 'Add Patient';
        document.getElementById('form-method').value = 'POST';
        modal.classList.remove('hidden');
    });

    // Handle "Add First Patient" button
    const addFirstPatientBtn = document.getElementById('add-first-patient-btn');
    if (addFirstPatientBtn) {
        addFirstPatientBtn.addEventListener('click', () => {
            resetForm();
            modalTitle.textContent = 'Add New Patient';
            submitBtn.textContent = 'Add Patient';
            document.getElementById('form-method').value = 'POST';
            modal.classList.remove('hidden');
        });
    }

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
        const patientId = document.getElementById('patient-id').value;
        const method = document.getElementById('form-method').value;

        let url = '{{ route("admin.patients.store") }}';
        let fetchOptions = {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        };

        if (method === 'PUT') {
            url = `/admin/patients/${patientId}`;
            formData.append('_method', 'PUT');
        }

        try {
            const response = await fetch(url, fetchOptions);
            const result = await response.json();

            if (result.success) {
                showSuccess(method === 'POST' ? 'Patient Added' : 'Patient Updated', result.message);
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
        document.getElementById('patient-id').value = '';
        document.getElementById('form-method').value = 'POST';
    }

    // Search and filter functionality
    const searchInput = document.getElementById('search-input');
    const statusFilter = document.getElementById('status-filter');

    searchInput.addEventListener('input', filterPatients);
    statusFilter.addEventListener('change', filterPatients);
});

// Global functions for edit and delete
function editPatient(patient) {
    const modal = document.getElementById('patient-modal');
    const modalTitle = document.getElementById('modal-title');
    const submitBtn = document.getElementById('submit-btn');

    // Populate form fields
    document.getElementById('patient-id').value = patient.id || patient.patient_id?.replace('P', '');
    document.getElementById('patient-name').value = patient.name || '';
    document.getElementById('patient-email').value = patient.email || '';
    document.getElementById('patient-age').value = patient.age || '';
    document.getElementById('patient-gender').value = patient.gender || '';
    document.getElementById('patient-phone').value = patient.phone || '';
    document.getElementById('patient-address').value = patient.address || '';
    document.getElementById('patient-blood-type').value = patient.blood_type || '';
    document.getElementById('patient-height').value = patient.height || '';
    document.getElementById('patient-weight').value = patient.weight || '';
    document.getElementById('patient-emergency-name').value = patient.emergency_contact_name || '';
    document.getElementById('patient-emergency-phone').value = patient.emergency_contact_phone || '';
    document.getElementById('patient-allergies').value = patient.allergies || '';
    document.getElementById('patient-conditions').value = patient.medical_conditions || '';

    // Update modal
    modalTitle.textContent = 'Edit Patient';
    submitBtn.textContent = 'Update Patient';
    document.getElementById('form-method').value = 'PUT';

    modal.classList.remove('hidden');
}

function deletePatient(patientId, patientName) {
    showConfirm(
        'Delete Patient',
        `Are you sure you want to delete <strong>${patientName}</strong>?<br><br>This action cannot be undone and will remove all associated appointments and prescriptions.`,
        async function() {
            try {
                const response = await fetch(`/admin/patients/${patientId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showSuccess('Patient Deleted', result.message);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showError('Error', result.message || 'Failed to delete patient.');
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Error', 'An error occurred while deleting the patient.');
            }
        }
    );
}

// Filter patients function
function filterPatients() {
    const searchTerm = document.getElementById('search-input').value.toLowerCase();
    const statusFilter = document.getElementById('status-filter').value.toLowerCase();
    const cards = document.querySelectorAll('.grid > div:not(.col-span-full)');

    cards.forEach(card => {
        const patientName = card.querySelector('h3')?.textContent.toLowerCase() || '';
        const patientEmail = card.querySelector('svg + span')?.textContent.toLowerCase() || '';
        const patientPhone = card.querySelectorAll('svg + span')[1]?.textContent.toLowerCase() || '';
        const status = 'active'; // Default status since we don't have inactive patients

        const matchesSearch = patientName.includes(searchTerm) ||
                            patientEmail.includes(searchTerm) ||
                            patientPhone.includes(searchTerm);
        const matchesStatus = !statusFilter || status === statusFilter;

        if (matchesSearch && matchesStatus) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}


</script>

@endsection
