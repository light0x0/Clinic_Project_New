@extends('layouts.main')
@section('middle')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="  mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Doctor Management</h1>
                <p class="mt-2 text-gray-600">Manage all doctors in your clinic</p>
            </div>
            <button id="add-doctor-btn" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Add New Doctor
            </button>
        </div>

        <!-- Search and Filter -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
            <div class="p-6">
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <input type="text" id="search-input" placeholder="Search doctors..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                    <div class="flex gap-2">
                        <select id="specialty-filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">All Specialties</option>
                            <option value="Cardiology">Cardiology</option>
                            <option value="Dermatology">Dermatology</option>
                            <option value="Neurology">Neurology</option>
                            <option value="Pediatrics">Pediatrics</option>
                            <option value="General Medicine">General Medicine</option>
                        </select>
                        <button onclick="filterDoctors()" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg font-medium transition-colors">
                            Filter
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Doctors Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @if(isset($doctors) && count($doctors) > 0)
                @foreach($doctors as $doctor)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <div class="flex-shrink-0 h-16 w-16">
                                    <div class="h-16 w-16 rounded-full bg-purple-100 flex items-center justify-center">
                                        <span class="text-xl font-medium text-purple-600">
                                            {{ substr($doctor->name ?? 'D', 0, 1) }}{{ substr(explode(' ', $doctor->name ?? 'R')[1] ?? 'R', 0, 1) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">Dr. {{ $doctor->name ?? 'N/A' }}</h3>
                                    <p class="text-sm text-gray-600">{{ $doctor->specialty ?? 'General Medicine' }}</p>
                                </div>
                            </div>

                            <div class="space-y-2 mb-4">
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $doctor->email ?? 'N/A' }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    {{ $doctor->phone ?? 'N/A' }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $doctor->experience ?? '0' }} years experience
                                </div>
                            </div>

                            <div class="flex items-center justify-between mb-4">
                                <span class="px-2 py-1 text-xs font-medium rounded-full
                                    {{ ($doctor->status ?? 'active') === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($doctor->status ?? 'active') }}
                                </span>
                                <div class="text-sm text-gray-600">
                                    <span class="font-medium">{{ $doctor->patients_count ?? '0' }}</span> patients
                                </div>
                            </div>

                            <div class="flex space-x-2">
                                <button onclick="showInfo('Doctor Profile', '<strong>{{ $doctor->name }}</strong><br><br>Specialty: {{ $doctor->specialty }}<br>Email: {{ $doctor->email }}<br>Phone: {{ $doctor->phone }}<br>Experience: {{ $doctor->experience }} years<br>Patients: {{ $doctor->patients_count }}')" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                                    View Profile
                                </button>
                                <button onclick="editDoctor({{ json_encode($doctor) }})" class="px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                    Edit
                                </button>
                                <button onclick="deleteDoctor({{ json_encode($doctor) }})" class="px-3 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition-colors">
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No doctors found</h3>
                        <p class="text-gray-600 mb-6">Get started by adding your first doctor to the clinic.</p>
                        <button id="add-first-doctor-btn" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                            Add First Doctor
                        </button>
                    </div>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if(isset($doctors) && method_exists($doctors, 'links'))
            <div class="mt-8">
                {{ $doctors->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add/Edit Doctor Modal -->
<div id="doctor-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-6">
                <h3 id="modal-title" class="text-lg font-medium text-gray-900">Add New Doctor</h3>
                <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="doctor-form" class="space-y-6">
                @csrf
                <input type="hidden" id="doctor-id" name="doctor_id">
                <input type="hidden" id="form-method" name="_method" value="POST">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input type="text" id="doctor-name" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input type="email" id="doctor-email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Specialty *</label>
                        <select id="doctor-specialty" name="specialty" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Select Specialty</option>
                            <option value="Cardiology">Cardiology</option>
                            <option value="Dermatology">Dermatology</option>
                            <option value="Pediatrics">Pediatrics</option>
                            <option value="Neurology">Neurology</option>
                            <option value="General Medicine">General Medicine</option>
                            <option value="Orthopedics">Orthopedics</option>
                            <option value="Psychiatry">Psychiatry</option>
                            <option value="Radiology">Radiology</option>
                            <option value="Surgery">Surgery</option>
                            <option value="Oncology">Oncology</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone *</label>
                        <input type="tel" id="doctor-phone" name="phone" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Age *</label>
                        <input type="number" id="doctor-age" name="age" required min="25" max="80" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Gender *</label>
                        <select id="doctor-gender" name="gender" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Experience (Years) *</label>
                        <input type="number" id="doctor-experience" name="experience" required min="0" max="50" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                    <textarea id="doctor-address" name="address" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                    <textarea id="doctor-bio" name="bio" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Brief professional biography..."></textarea>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button" id="cancel-btn" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">
                        Cancel
                    </button>
                    <button type="submit" id="submit-btn" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors">
                        Add Doctor
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('doctor-modal');
    const addDoctorBtn = document.getElementById('add-doctor-btn');
    const addFirstDoctorBtn = document.getElementById('add-first-doctor-btn');
    const closeModal = document.getElementById('close-modal');
    const cancelBtn = document.getElementById('cancel-btn');
    const form = document.getElementById('doctor-form');
    const modalTitle = document.getElementById('modal-title');
    const submitBtn = document.getElementById('submit-btn');

    // Open modal for adding new doctor
    [addDoctorBtn, addFirstDoctorBtn].forEach(btn => {
        if (btn) {
            btn.addEventListener('click', () => {
                resetForm();
                modalTitle.textContent = 'Add New Doctor';
                submitBtn.textContent = 'Add Doctor';
                document.getElementById('form-method').value = 'POST';
                modal.classList.remove('hidden');
            });
        }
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
        const doctorId = document.getElementById('doctor-id').value;
        const method = document.getElementById('form-method').value;

        let url = '{{ route("admin.doctors.store") }}';
        let fetchOptions = {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        };

        if (method === 'PUT') {
            url = `/admin/doctors/${doctorId}`;
            formData.append('_method', 'PUT');
        }

        try {
            const response = await fetch(url, fetchOptions);
            const result = await response.json();

            if (result.success) {
                showSuccess(method === 'POST' ? 'Doctor Added' : 'Doctor Updated', result.message);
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
        document.getElementById('doctor-id').value = '';
        document.getElementById('form-method').value = 'POST';
    }

    // Search and filter functionality
    const searchInput = document.getElementById('search-input');
    const specialtyFilter = document.getElementById('specialty-filter');

    searchInput.addEventListener('input', filterDoctors);
    specialtyFilter.addEventListener('change', filterDoctors);
});

// Global functions for edit and delete
function editDoctor(doctor) {
    const modal = document.getElementById('doctor-modal');
    const modalTitle = document.getElementById('modal-title');
    const submitBtn = document.getElementById('submit-btn');

    // Populate form fields
    document.getElementById('doctor-id').value = doctor.id;
    document.getElementById('doctor-name').value = doctor.name || '';
    document.getElementById('doctor-email').value = doctor.email || '';
    document.getElementById('doctor-specialty').value = doctor.specialty || '';
    document.getElementById('doctor-phone').value = doctor.phone || '';
    document.getElementById('doctor-age').value = doctor.age || '';
    document.getElementById('doctor-gender').value = doctor.gender || '';
    document.getElementById('doctor-experience').value = doctor.experience || '';
    document.getElementById('doctor-address').value = doctor.address || '';
    document.getElementById('doctor-bio').value = doctor.bio || '';

    // Update modal
    modalTitle.textContent = 'Edit Doctor';
    submitBtn.textContent = 'Update Doctor';
    document.getElementById('form-method').value = 'PUT';

    modal.classList.remove('hidden');
}

function deleteDoctor(doctor) {
    showConfirm(
        'Delete Doctor',
        `Are you sure you want to delete <strong>Dr. ${doctor.name}</strong>?<br><br>This action cannot be undone and will remove all associated appointments and prescriptions.`,
        async function() {
            try {
                const response = await fetch(`/admin/doctors/${doctor.id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showSuccess('Doctor Deleted', result.message);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showError('Error', result.message || 'Failed to delete doctor.');
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Error', 'An error occurred while deleting the doctor.');
            }
        }
    );
}

// Filter doctors function
function filterDoctors() {
    const searchTerm = document.getElementById('search-input').value.toLowerCase();
    const specialtyFilter = document.getElementById('specialty-filter').value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');

    rows.forEach(row => {
        const doctorName = row.querySelector('td:first-child')?.textContent.toLowerCase() || '';
        const doctorSpecialty = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase() || '';
        const doctorEmail = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || '';

        const matchesSearch = doctorName.includes(searchTerm) ||
                            doctorSpecialty.includes(searchTerm) ||
                            doctorEmail.includes(searchTerm);
        const matchesSpecialty = !specialtyFilter || doctorSpecialty.includes(specialtyFilter);

        if (matchesSearch && matchesSpecialty) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>

@endsection
