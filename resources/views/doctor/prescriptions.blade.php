@extends('layouts.main')
@section('middle')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="  mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Prescription Management</h1>
                <p class="mt-2 text-gray-600">Create and manage patient prescriptions</p>
            </div>
            <button id="new-prescription-btn" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                New Prescription
            </button>
        </div>

        <!-- Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Medications Prescribed</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalPrescriptions ?? '0' }}</p>
                        <p class="text-xs text-gray-500 mt-1">All time total</p>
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
                        <p class="text-sm text-gray-600">Currently Active</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $activePrescriptions ?? '0' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Ongoing treatments</p>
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
                        <p class="text-sm text-gray-600">August Prescriptions</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $thisMonthPrescriptions ?? '0' }}</p>
                        <p class="text-xs text-gray-500 mt-1">This month's activity</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Prescriptions List -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Recent Prescriptions</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medication</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dosage</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @if(isset($prescriptions) && count($prescriptions) > 0)
                            @foreach($prescriptions as $prescription)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $prescription->patient_name ?? 'N/A' }}</div>
                                        <div class="text-sm text-gray-500">ID: {{ $prescription->patient_id ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $prescription->medication ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $prescription->dosage ?? 'N/A' }}</div>
                                        <div class="text-sm text-gray-500">{{ $prescription->frequency ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $prescription->duration ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $prescription->prescribed_date ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            {{ ($prescription->status ?? 'active') === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($prescription->status ?? 'active') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <button onclick="showInfo('Prescription Details', '<strong>{{ $prescription->medication }}</strong> for <strong>{{ $prescription->patient_name }}</strong><br><br>Dosage: {{ $prescription->dosage }}<br>Frequency: {{ $prescription->frequency }}<br>Duration: {{ $prescription->duration }}<br>Prescribed: {{ $prescription->prescribed_date }}<br>Status: {{ $prescription->status }}<br>Refills: {{ $prescription->refills_remaining }}')" class="text-purple-600 hover:text-purple-900">View</button>
                                            <button onclick="editPrescription({{ json_encode($prescription) }})" class="text-blue-600 hover:text-blue-900">Edit</button>
                                            <button onclick="deletePrescription({{ json_encode($prescription) }})" class="text-red-600 hover:text-red-900">Cancel</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <p class="text-lg font-medium">No prescriptions found</p>
                                        <p class="text-sm">Create your first prescription to get started.</p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- New Prescription Modal -->
<div id="prescription-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-medium text-gray-900">Create New Prescription</h3>
                <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="prescription-form" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Patient</label>
                        <select name="patient_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Select Patient</option>
                            @if(isset($patients))
                                @foreach($patients as $patient)
                                    <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->patient_id }})</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Medication</label>
                        <input type="text" name="medication" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="e.g., Lisinopril 10mg">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Dosage</label>
                        <input type="text" name="dosage" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="e.g., Once daily with food">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Frequency</label>
                        <select name="frequency" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Select Frequency</option>
                            <option value="Once daily">Once daily</option>
                            <option value="Twice daily">Twice daily</option>
                            <option value="Three times daily">Three times daily</option>
                            <option value="Four times daily">Four times daily</option>
                            <option value="As needed">As needed</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Duration</label>
                        <input type="text" name="duration" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="e.g., 30 days, 3 months">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Refills</label>
                        <select name="refills" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="0">0 refills</option>
                            <option value="1">1 refill</option>
                            <option value="2">2 refills</option>
                            <option value="3">3 refills</option>
                            <option value="4">4 refills</option>
                            <option value="5">5 refills</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Instructions</label>
                    <textarea name="instructions" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Special instructions for the patient..."></textarea>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button" id="cancel-btn" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors">
                        Create Prescription
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('prescription-modal');
    const newPrescriptionBtn = document.getElementById('new-prescription-btn');
    const closeModal = document.getElementById('close-modal');
    const cancelBtn = document.getElementById('cancel-btn');
    const form = document.getElementById('prescription-form');

    // Open modal
    newPrescriptionBtn.addEventListener('click', () => {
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
            const response = await fetch('{{ route("doctor.prescriptions.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const result = await response.json();

            if (result.success) {
                showSuccess('Prescription Created', 'Prescription created successfully!');
                modal.classList.add('hidden');
                form.reset();
                // Optionally reload the page or update the table
                setTimeout(() => location.reload(), 1500);
            } else {
                showError('Error', 'Error creating prescription. Please try again.');
            }
        } catch (error) {
            console.error('Error:', error);
            showError('Error', 'Error creating prescription. Please try again.');
        }
    });
});

// Global functions for edit and delete prescriptions
function editPrescription(prescription) {
    showModal({
        title: 'Edit Prescription',
        content: `
            <form id="edit-prescription-form" class="space-y-4">
                <input type="hidden" id="prescription-id" value="${prescription.id}">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Patient</label>
                    <input type="text" value="${prescription.patient_name}" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Medication *</label>
                    <input type="text" id="edit-medication" value="${prescription.medication}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Dosage *</label>
                        <input type="text" id="edit-dosage" value="${prescription.dosage}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Frequency *</label>
                        <input type="text" id="edit-frequency" value="${prescription.frequency}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Duration *</label>
                        <input type="text" id="edit-duration" value="${prescription.duration}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Refills Remaining</label>
                        <input type="number" id="edit-refills" value="${prescription.refills_remaining}" min="0" max="10" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Instructions</label>
                    <textarea id="edit-instructions" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">${prescription.instructions || ''}</textarea>
                </div>
            </form>
        `,
        type: 'confirm',
        showCancel: true,
        confirmText: 'Update Prescription',
        onConfirm: async function() {
            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('medication', document.getElementById('edit-medication').value);
            formData.append('dosage', document.getElementById('edit-dosage').value);
            formData.append('frequency', document.getElementById('edit-frequency').value);
            formData.append('duration', document.getElementById('edit-duration').value);
            formData.append('refills_remaining', document.getElementById('edit-refills').value);
            formData.append('instructions', document.getElementById('edit-instructions').value);

            try {
                const response = await fetch(`/doctor/prescriptions/${prescription.id}`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showSuccess('Prescription Updated', result.message);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showError('Error', result.message || 'Failed to update prescription.');
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Error', 'An error occurred while updating the prescription.');
            }
        }
    });
}

function deletePrescription(prescription) {
    showConfirm(
        'Cancel Prescription',
        `Are you sure you want to cancel <strong>${prescription.medication}</strong> for <strong>${prescription.patient_name}</strong>?<br><br>This action cannot be undone.`,
        async function() {
            try {
                const response = await fetch(`/doctor/prescriptions/${prescription.id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showSuccess('Prescription Cancelled', result.message);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showError('Error', result.message || 'Failed to cancel prescription.');
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Error', 'An error occurred while cancelling the prescription.');
            }
        }
    );
}
</script>

@endsection
