@extends('layouts.main')
@section('middle')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="  mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Online Pharmacy</h1>
            <p class="mt-2 text-gray-600">Browse and purchase medications online with convenient delivery</p>
        </div>

   

        @if($medicines->count() > 0)
            <!-- Search and Filter -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0 md:space-x-4">
                    <div class="flex-1">
                        <input type="text" id="medicine-search" placeholder="Search medicines by name..." 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>
                    <div class="flex space-x-4">
                        <select id="category-filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}">{{ $category }}</option>
                            @endforeach
                        </select>
                        <select id="prescription-filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">All Medicines</option>
                            <option value="no">Over-the-Counter</option>
                            <option value="yes">Prescription Required</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Medicines Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="medicines-grid">
                @foreach($medicines as $medicine)
                    <div class="medicine-card bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow"
                         data-name="{{ strtolower($medicine->name) }}"
                         data-category="{{ $medicine->category }}"
                         data-prescription="{{ $medicine->prescription_required ? 'yes' : 'no' }}">
                        <div class="aspect-w-16 aspect-h-9 bg-gray-200">
                            <div class="w-full h-48 bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center overflow-hidden rounded-t-lg">
                                @if($medicine->image_url)
                                    <img src="{{ $medicine->image_url }}" alt="{{ $medicine->name }}"
                                         class="max-w-full max-h-full object-contain">
                                @else
                                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 7.172V5L8 4z"></path>
                                    </svg>
                                @endif
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $medicine->name }}</h3>
                                    @if($medicine->brand_name)
                                        <p class="text-sm text-gray-500">{{ $medicine->brand_name }}</p>
                                    @endif
                                </div>
                                <div class="text-right">
                                    <span class="text-sm text-gray-500">Stock: {{ $medicine->stock_quantity }}</span>
                                    @if($medicine->is_low_stock)
                                        <span class="block text-xs text-orange-600 font-medium">Low Stock</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">{{ $medicine->category }}</span>
                                <span class="inline-block bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full ml-1">{{ $medicine->dosage_form }}</span>
                                @if($medicine->prescription_required)
                                    <span class="inline-block bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full ml-1">Prescription Required</span>
                                @endif
                            </div>
                            
                            <p class="text-gray-600 text-sm mb-4">{{ $medicine->description ?: 'No description available' }}</p>
                            
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-2xl font-bold text-purple-600">${{ $medicine->formatted_price }}</span>
                                <div class="flex items-center space-x-2">
                                    <label class="text-sm text-gray-600">Qty:</label>
                                    <input type="number" value="1" min="1" max="{{ $medicine->stock_quantity }}" class="quantity-input w-16 px-2 py-1 border border-gray-300 rounded text-center">
                                </div>
                            </div>
                            
                            @if($medicine->prescription_required)
                                <button onclick="showInfo('Prescription Required', 'This medication requires a valid prescription from your doctor. Please consult with your healthcare provider first.')" 
                                        class="w-full bg-gray-400 text-white py-2 px-4 rounded-lg font-medium cursor-not-allowed mb-2">
                                    Prescription Required
                                </button>
                            @else
                                <button class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 px-4 rounded-lg font-medium transition-colors buy-now-btn mb-2"
                                        data-product="{{ $medicine->name }}"
                                        data-price="{{ $medicine->unit_price }}"
                                        data-medicine-id="{{ $medicine->id }}">
                                    Add to Cart
                                </button>
                            @endif
                            
                            @if($medicine->usage_instructions || $medicine->side_effects)
                                <button onclick="showMedicineInfo({{ json_encode($medicine) }})" 
                                        class="w-full text-purple-600 hover:text-purple-800 text-sm font-medium">
                                    View Details & Information
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 7.172V5L8 4z"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Medicines Available</h3>
                <p class="text-gray-600">There are currently no medicines available in our online pharmacy. Please check back later or contact your healthcare provider.</p>
            </div>
        @endif
    </div>
</div>

<!-- Payment Modal -->
<div id="payment-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium text-gray-900">Complete Purchase</h3>
            <button id="close-payment-modal" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div id="order-summary" class="mb-6">
            <!-- Order details will be populated here -->
        </div>

        <form id="payment-form">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                <input type="number" id="quantity" value="1" min="1" max="10" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Card Information</label>
                <div id="card-element" class="p-3 border border-gray-300 rounded-md">
                    <!-- Stripe Elements will create form elements here -->
                </div>
                <div id="card-errors" role="alert" class="text-red-600 text-sm mt-2"></div>
            </div>

            <button type="submit" id="submit-payment" class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 px-4 rounded-lg font-medium transition-colors">
                Complete Purchase
            </button>
        </form>
    </div>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Stripe
    console.log('Stripe Key:', '{{ $stripeKey }}'); // Debug log
    const stripe = Stripe('{{ $stripeKey }}');
    const elements = stripe.elements();
    const cardElement = elements.create('card');
    cardElement.mount('#card-element');

    const modal = document.getElementById('payment-modal');
    const closeModal = document.getElementById('close-payment-modal');
    const form = document.getElementById('payment-form');

    // Handle payment modal
    document.querySelectorAll('.buy-now-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            console.log('Buy now button clicked'); // Debug log

            const productName = this.getAttribute('data-product');
            const price = this.getAttribute('data-price');
            const medicineId = this.getAttribute('data-medicine-id');
            const cardQuantity = this.closest('.medicine-card').querySelector('.quantity-input').value || 1;
            const maxStock = this.closest('.medicine-card').querySelector('.quantity-input').getAttribute('max') || 10;

            console.log('Button data:', { productName, price, medicineId, cardQuantity }); // Debug log

            // Set form data attributes
            form.setAttribute('data-medicine-id', medicineId);
            form.setAttribute('data-medicine-name', productName);
            form.setAttribute('data-unit-price', price);

            // Set quantity in modal
            const modalQuantityInput = document.getElementById('quantity');
            modalQuantityInput.value = cardQuantity;
            modalQuantityInput.setAttribute('max', maxStock);

            // Update order summary
            updateOrderSummary(productName, price, cardQuantity);

            modal.classList.remove('hidden');
        });
    });

    // Function to update order summary
    function updateOrderSummary(productName, price, quantity) {
        const total = (parseFloat(price) * parseInt(quantity)).toFixed(2);
        document.getElementById('order-summary').innerHTML = `
            <div class="border-b border-gray-200 pb-4 mb-4">
                <h4 class="font-medium text-gray-900">${productName}</h4>
                <p class="text-sm text-gray-600">Quantity: ${quantity}</p>
                <p class="text-sm text-gray-600">Unit Price: $${price}</p>
                <p class="text-lg font-bold text-purple-600">Total: $${total}</p>
            </div>
        `;
    }

    // Update order summary when quantity changes
    document.getElementById('quantity').addEventListener('input', function() {
        const productName = form.getAttribute('data-medicine-name');
        const price = form.getAttribute('data-unit-price');
        const quantity = this.value;
        if (productName && price) {
            updateOrderSummary(productName, price, quantity);
        }
    });

    closeModal.addEventListener('click', () => {
        modal.classList.add('hidden');
    });

    // Handle form submission
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        console.log('Form submitted'); // Debug log

        const quantityInput = document.getElementById('quantity');
        const quantity = parseInt(quantityInput.value) || 1;
        const medicineId = form.getAttribute('data-medicine-id');
        const medicineName = form.getAttribute('data-medicine-name');

        console.log('Form data:', { quantity, medicineId, medicineName }); // Debug log

        // Clear previous errors
        document.getElementById('card-errors').textContent = '';

        try {
            // Create payment method
            const { error, paymentMethod } = await stripe.createPaymentMethod({
                type: 'card',
                card: cardElement,
            });

            if (error) {
                document.getElementById('card-errors').textContent = error.message;
                return;
            }

            // Show loading state
            const submitButton = form.querySelector('button[type="submit"]');
            const originalText = submitButton.textContent;
            submitButton.textContent = 'Processing...';
            submitButton.disabled = true;

            // Send payment to server
            const response = await fetch('/patient/purchase-medicine', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    medicine_id: medicineId,
                    quantity: quantity,
                    payment_method_id: paymentMethod.id
                })
            });

            console.log('Response status:', response.status);
            console.log('Response headers:', response.headers);

            if (!response.ok) {
                const errorText = await response.text();
                console.error('Server error response:', errorText);
                throw new Error(`Server error: ${response.status} - ${errorText}`);
            }

            const result = await response.json();

            if (result.success) {
                showSuccess('Payment Successful', 'Your order has been placed successfully!');
                modal.classList.add('hidden');
                cardElement.clear();

                // Refresh page to show updated stock
                setTimeout(() => {
                    window.location.reload();
                }, 2000);

            } else if (result.requires_action) {
                // Handle 3D Secure authentication
                const { error: confirmError } = await stripe.confirmCardPayment(
                    result.payment_intent.client_secret
                );

                if (confirmError) {
                    document.getElementById('card-errors').textContent = confirmError.message;
                } else {
                    // Confirm payment on server
                    const confirmResponse = await fetch('/patient/confirm-payment', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            payment_intent_id: result.payment_intent.id
                        })
                    });

                    const confirmResult = await confirmResponse.json();

                    if (confirmResult.success) {
                        showSuccess('Payment Successful', 'Your order has been placed successfully!');
                        modal.classList.add('hidden');
                        cardElement.clear();
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else {
                        document.getElementById('card-errors').textContent = confirmResult.message;
                    }
                }
            } else {
                document.getElementById('card-errors').textContent = result.message || 'Payment failed. Please try again.';
            }

        } catch (error) {
            console.error('Payment error details:', error);
            document.getElementById('card-errors').textContent = 'Payment error: ' + (error.message || 'An error occurred while processing your payment. Please try again.');
        } finally {
            // Reset button state
            const submitButton = form.querySelector('button[type="submit"]');
            submitButton.textContent = originalText;
            submitButton.disabled = false;
        }
    });

    // Search and filter functionality
    const searchInput = document.getElementById('medicine-search');
    const categoryFilter = document.getElementById('category-filter');
    const prescriptionFilter = document.getElementById('prescription-filter');

    function filterMedicines() {
        const searchTerm = searchInput?.value.toLowerCase() || '';
        const selectedCategory = categoryFilter?.value || '';
        const selectedPrescription = prescriptionFilter?.value || '';

        const medicineCards = document.querySelectorAll('.medicine-card');

        medicineCards.forEach(card => {
            const medicineName = card.getAttribute('data-name') || '';
            const medicineCategory = card.getAttribute('data-category') || '';
            const prescriptionRequired = card.getAttribute('data-prescription') || '';

            const matchesSearch = medicineName.includes(searchTerm);
            const matchesCategory = !selectedCategory || medicineCategory === selectedCategory;
            const matchesPrescription = !selectedPrescription || prescriptionRequired === selectedPrescription;

            if (matchesSearch && matchesCategory && matchesPrescription) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Add event listeners
    if (searchInput) searchInput.addEventListener('input', filterMedicines);
    if (categoryFilter) categoryFilter.addEventListener('change', filterMedicines);
    if (prescriptionFilter) prescriptionFilter.addEventListener('change', filterMedicines);
});

// Helper functions for notifications
function showSuccess(title, message) {
    alert(title + ': ' + message);
}

function showError(message) {
    alert('Error: ' + message);
}

function showInfo(title, message) {
    alert(title + ': ' + message);
}

// Function to show medicine details
function showMedicineInfo(medicine) {
    const details = `
        <div class="space-y-4">
            <div>
                <h4 class="font-medium text-gray-900 mb-2">Medicine Information</h4>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><strong>Generic Name:</strong> ${medicine.generic_name || 'N/A'}</div>
                    <div><strong>Brand Name:</strong> ${medicine.brand_name || 'N/A'}</div>
                    <div><strong>Category:</strong> ${medicine.category || 'N/A'}</div>
                    <div><strong>Form:</strong> ${medicine.dosage_form || 'N/A'}</div>
                    <div><strong>Strength:</strong> ${medicine.strength || 'N/A'}</div>
                    <div><strong>Price:</strong> $${medicine.formatted_price || medicine.unit_price}</div>
                </div>
            </div>

            ${medicine.usage_instructions ? `
                <div>
                    <h4 class="font-medium text-gray-900 mb-2">Usage Instructions</h4>
                    <p class="text-sm text-gray-600">${medicine.usage_instructions}</p>
                </div>
            ` : ''}

            ${medicine.side_effects ? `
                <div>
                    <h4 class="font-medium text-gray-900 mb-2">Side Effects</h4>
                    <p class="text-sm text-gray-600">${medicine.side_effects}</p>
                </div>
            ` : ''}

            ${medicine.contraindications ? `
                <div>
                    <h4 class="font-medium text-gray-900 mb-2">Contraindications</h4>
                    <p class="text-sm text-gray-600">${medicine.contraindications}</p>
                </div>
            ` : ''}

            <div class="bg-yellow-50 border border-yellow-200 rounded-md p-3">
                <p class="text-sm text-yellow-800">
                    <strong>Important:</strong> Always consult with your healthcare provider before taking any medication.
                    This information is for reference only and should not replace professional medical advice.
                </p>
            </div>
        </div>
    `;

    showInfo(`${medicine.name} - Details`, details);
}
</script>

@endsection
