@extends('layouts.main')
@section('middle')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="  mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Medicine & Inventory Management</h1>
                <p class="mt-2 text-gray-600">Manage medicines, track inventory, and monitor stock levels</p>
            </div>
            <div class="flex space-x-3">
                <div class="relative">
                    <button id="export-medicines-btn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div id="export-medicines-dropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-md shadow-lg z-10 border border-gray-200">
                        <div class="py-1">
                            <button onclick="exportMedicines('pdf')" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <svg class="w-4 h-4 mr-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                Export Medicines (PDF)
                            </button>

                            <button onclick="exportLowStock()" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <svg class="w-4 h-4 mr-3 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.268 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                Low Stock Report (PDF)
                            </button>
                        </div>
                    </div>
                </div>
                <button id="add-medicine-btn" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    Add New Medicine
                </button>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 7.172V5L8 4z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Medicines</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $totalMedicines }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-yellow-100 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.268 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Low Stock</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $lowStockMedicines }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-red-100 rounded-lg">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Expired</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $expiredMedicines }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-orange-100 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Near Expiry</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $nearExpiryMedicines }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Medicines Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">All Medicines</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medicine</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiry</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($medicines as $medicine)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
                                    @if($medicine->getImageUrl())
                                        <img src="{{ $medicine->getImageUrl() }}" alt="{{ $medicine->name }}"
                                             class="max-w-full max-h-full object-contain">
                                    @else
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 7.172V5L8 4z"></path>
                                        </svg>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $medicine->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $medicine->dosage_form }} - {{ $medicine->strength }}</div>
                                    @if($medicine->generic_name)
                                        <div class="text-xs text-gray-400">Generic: {{ $medicine->generic_name }}</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900">{{ $medicine->category ?? 'N/A' }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $medicine->stock_quantity }}</div>
                                <div class="text-xs text-gray-500">Min: {{ $medicine->minimum_stock_level }}</div>
                                @if($medicine->stock_status === 'low_stock')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Low Stock
                                    </span>
                                @elseif($medicine->stock_status === 'out_of_stock')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Out of Stock
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                ${{ number_format($medicine->unit_price, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($medicine->expiry_date)
                                    <div class="text-sm text-gray-900">{{ $medicine->expiry_date }}</div>
                                    @if($medicine->is_expired)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Expired
                                        </span>
                                    @elseif($medicine->is_near_expiry)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                            Near Expiry
                                        </span>
                                    @endif
                                @else
                                    <span class="text-sm text-gray-500">N/A</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($medicine->status === 'active')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Active
                                    </span>
                                @elseif($medicine->status === 'inactive')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Inactive
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Discontinued
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="editMedicine({
                                    id: {{ $medicine->id }},
                                    name: '{{ addslashes($medicine->name) }}',
                                    generic_name: '{{ addslashes($medicine->generic_name ?? '') }}',
                                    brand_name: '{{ addslashes($medicine->brand_name ?? '') }}',
                                    category: '{{ addslashes($medicine->category ?? '') }}',
                                    description: '{{ addslashes($medicine->description ?? '') }}',
                                    dosage_form: '{{ addslashes($medicine->dosage_form) }}',
                                    strength: '{{ addslashes($medicine->strength) }}',
                                    unit_price: {{ $medicine->unit_price }},
                                    stock_quantity: {{ $medicine->stock_quantity }},
                                    minimum_stock_level: {{ $medicine->minimum_stock_level }},
                                    supplier: '{{ addslashes($medicine->supplier ?? '') }}',
                                    batch_number: '{{ addslashes($medicine->batch_number ?? '') }}',
                                    manufacturing_date: '{{ $medicine->manufacturing_date ? $medicine->manufacturing_date->format('Y-m-d') : '' }}',
                                    expiry_date: '{{ $medicine->expiry_date ? $medicine->expiry_date->format('Y-m-d') : '' }}',
                                    storage_conditions: '{{ addslashes($medicine->storage_conditions ?? '') }}',
                                    status: '{{ $medicine->status }}',
                                    prescription_required: {{ $medicine->prescription_required ? 'true' : 'false' }},
                                    image_url: '{{ $medicine->getImageUrl() }}'
                                })" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                <button onclick="deleteMedicine({{ $medicine->id }})" class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $medicines->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Medicine Modal -->
<div id="medicine-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 id="modal-title" class="text-lg font-medium text-gray-900">Add New Medicine</h3>
            <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form id="medicine-form" class="space-y-4" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="medicine-id" name="medicine_id">
            <input type="hidden" id="form-method" name="_method" value="POST">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Medicine Name *</label>
                    <input type="text" id="name" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Generic Name</label>
                    <input type="text" id="generic_name" name="generic_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Brand Name</label>
                    <input type="text" id="brand_name" name="brand_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select id="category" name="category" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">Select Category</option>
                        <option value="Antibiotics">Antibiotics</option>
                        <option value="Pain Relief">Pain Relief</option>
                        <option value="Cardiovascular">Cardiovascular</option>
                        <option value="Diabetes">Diabetes</option>
                        <option value="Respiratory">Respiratory</option>
                        <option value="Gastrointestinal">Gastrointestinal</option>
                        <option value="Vitamins & Supplements">Vitamins & Supplements</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dosage Form *</label>
                    <select id="dosage_form" name="dosage_form" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">Select Form</option>
                        <option value="Tablet">Tablet</option>
                        <option value="Capsule">Capsule</option>
                        <option value="Syrup">Syrup</option>
                        <option value="Injection">Injection</option>
                        <option value="Cream">Cream</option>
                        <option value="Ointment">Ointment</option>
                        <option value="Drops">Drops</option>
                        <option value="Inhaler">Inhaler</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Strength *</label>
                    <input type="text" id="strength" name="strength" required placeholder="e.g., 500mg, 10ml" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit Price *</label>
                    <input type="number" id="unit_price" name="unit_price" required step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity *</label>
                    <input type="number" id="stock_quantity" name="stock_quantity" required min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Minimum Stock Level *</label>
                    <input type="number" id="minimum_stock_level" name="minimum_stock_level" required min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Supplier</label>
                    <input type="text" id="supplier" name="supplier" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Batch Number</label>
                    <input type="text" id="batch_number" name="batch_number" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Manufacturing Date</label>
                    <input type="date" id="manufacturing_date" name="manufacturing_date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date</label>
                    <input type="date" id="expiry_date" name="expiry_date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                    <select id="status" name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="discontinued">Discontinued</option>
                    </select>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="prescription_required" name="prescription_required" value="1" checked class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                    <label for="prescription_required" class="ml-2 block text-sm text-gray-900">Prescription Required</label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea id="description" name="description" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Medicine Image</label>
                <input type="file" id="image" name="image" accept="image/*"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                <p class="text-xs text-gray-500 mt-1">Upload an image of the medicine (JPG, PNG, GIF - Max 2MB)</p>
                <div id="image-preview" class="mt-2 hidden">
                    <img id="preview-img" src="" alt="Preview" class="w-32 h-32 object-cover rounded-md border">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Storage Conditions</label>
                <input type="text" id="storage_conditions" name="storage_conditions" placeholder="e.g., Store in cool, dry place" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" id="cancel-btn" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</button>
                <button type="submit" id="submit-btn" class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700">Add Medicine</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('medicine-modal');
    const addMedicineBtn = document.getElementById('add-medicine-btn');
    const closeModal = document.getElementById('close-modal');
    const cancelBtn = document.getElementById('cancel-btn');
    const form = document.getElementById('medicine-form');
    const modalTitle = document.getElementById('modal-title');
    const submitBtn = document.getElementById('submit-btn');

    // Open modal for adding new medicine
    addMedicineBtn.addEventListener('click', () => {
        resetForm();
        modalTitle.textContent = 'Add New Medicine';
        submitBtn.textContent = 'Add Medicine';
        document.getElementById('form-method').value = 'POST';
        modal.classList.remove('hidden');
    });

    // Close modal
    closeModal.addEventListener('click', () => {
        modal.classList.add('hidden');
    });

    cancelBtn.addEventListener('click', () => {
        modal.classList.add('hidden');
    });

    // Handle form submission
    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(form);
        const medicineId = document.getElementById('medicine-id').value;
        const method = document.getElementById('form-method').value;

        // Handle prescription_required checkbox
        const prescriptionRequired = document.getElementById('prescription_required').checked;
        formData.set('prescription_required', prescriptionRequired ? '1' : '0');

        let url = '{{ route("admin.medicines.store") }}';
        let fetchOptions = {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        };

        if (method === 'PUT') {
            url = `/admin/medicines/${medicineId}`;
            formData.append('_method', 'PUT');
        }

        try {
            const response = await fetch(url, fetchOptions);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();

            if (result.success) {
                showSuccess(method === 'POST' ? 'Medicine Added' : 'Medicine Updated', result.message);
                modal.classList.add('hidden');
                resetForm();
                setTimeout(() => location.reload(), 1500);
            } else {
                showError('Error', result.message || 'An error occurred.');
            }
        } catch (error) {
            console.error('Error:', error);
            showError('Error', 'An error occurred while processing the request. Please check the console for details.');
        }
    });

    function resetForm() {
        form.reset();
        document.getElementById('medicine-id').value = '';
        document.getElementById('form-method').value = 'POST';
        document.getElementById('prescription_required').checked = true;
    }

    // These functions are now available globally from the main layout
    // showSuccess, showError, showInfo, showConfirm are defined in main.blade.php
});

// Edit medicine function
function editMedicine(medicine) {
    const modal = document.getElementById('medicine-modal');
    const modalTitle = document.getElementById('modal-title');
    const submitBtn = document.getElementById('submit-btn');

    // Populate form fields
    document.getElementById('medicine-id').value = medicine.id;
    document.getElementById('name').value = medicine.name || '';
    document.getElementById('generic_name').value = medicine.generic_name || '';
    document.getElementById('brand_name').value = medicine.brand_name || '';
    document.getElementById('category').value = medicine.category || '';
    document.getElementById('description').value = medicine.description || '';
    document.getElementById('dosage_form').value = medicine.dosage_form || '';
    document.getElementById('strength').value = medicine.strength || '';
    document.getElementById('unit_price').value = medicine.unit_price || '';
    document.getElementById('stock_quantity').value = medicine.stock_quantity || '';
    document.getElementById('minimum_stock_level').value = medicine.minimum_stock_level || '';
    document.getElementById('supplier').value = medicine.supplier || '';
    document.getElementById('batch_number').value = medicine.batch_number || '';
    document.getElementById('manufacturing_date').value = medicine.manufacturing_date || '';
    document.getElementById('expiry_date').value = medicine.expiry_date || '';
    document.getElementById('storage_conditions').value = medicine.storage_conditions || '';
    document.getElementById('status').value = medicine.status || 'active';
    document.getElementById('prescription_required').checked = medicine.prescription_required;

    // Handle image preview for editing
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const imageInput = document.getElementById('image');

    if (medicine.image_url) {
        previewImg.src = medicine.image_url;
        imagePreview.classList.remove('hidden');
    } else {
        imagePreview.classList.add('hidden');
    }

    // Clear the file input
    imageInput.value = '';

    // Update modal
    modalTitle.textContent = 'Edit Medicine';
    submitBtn.textContent = 'Update Medicine';
    document.getElementById('form-method').value = 'PUT';
    modal.classList.remove('hidden');
}

// Delete medicine function
async function deleteMedicine(medicineId) {
    showConfirm(
        'Delete Medicine',
        'Are you sure you want to delete this medicine? This action cannot be undone.',
        async function() {
            try {
                const response = await fetch(`/admin/medicines/${medicineId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showSuccess('Medicine Deleted', result.message);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showError('Error', result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Error', 'An error occurred while deleting the medicine.');
            }
        }
    );
}

// Export functions
function exportMedicines(format) {
    const url = '/admin/export/medicines-pdf';
    window.open(url, '_blank');
    document.getElementById('export-medicines-dropdown').classList.add('hidden');
    showSuccess('Export Started', 'Your PDF export has been started and will download shortly.');
}

function exportLowStock() {
    window.open('/admin/export/low-stock-pdf', '_blank');
    document.getElementById('export-medicines-dropdown').classList.add('hidden');
    showSuccess('Export Started', 'Your low stock report has been started and will download shortly.');
}

// Export dropdown functionality
document.addEventListener('DOMContentLoaded', function() {
    const exportBtn = document.getElementById('export-medicines-btn');
    const exportDropdown = document.getElementById('export-medicines-dropdown');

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

    // Image preview functionality
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');

    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    imagePreview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.classList.add('hidden');
            }
        });
    }
});
</script>

@endsection
