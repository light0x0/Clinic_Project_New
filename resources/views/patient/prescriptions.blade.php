@extends('layouts.main')
@section('middle')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="  mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">My Prescriptions & Medications</h1>
            <p class="mt-2 text-gray-600">View your prescriptions and purchase medications online</p>
        </div>

        <!-- My Medication Overview -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Current Medications</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $activePrescriptions ?? '3' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Active treatments</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Ready to Purchase</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $availableToOrder ?? '2' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Available in pharmacy</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Total Orders</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalOrders ?? '0' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Orders placed</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Healthcare Investment</p>
                        <p class="text-2xl font-bold text-gray-900">${{ number_format($totalSpentOnOrders ?? 0, 2) }}</p>
                        <p class="text-xs text-gray-500 mt-1">Total spent on orders</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="mb-6">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8">
                    <button class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm tab-button active" data-tab="prescriptions">
                        My Prescriptions
                    </button>
                    <button class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm tab-button" data-tab="orders">
                        Order History
                    </button>
                    <a href="{{ route('patient.pharmacy') }}" class="border-transparent text-purple-600 hover:text-purple-700 hover:border-purple-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                        Visit Online Pharmacy →
                    </a>
                </nav>
            </div>
        </div>

        <!-- Prescriptions Tab -->
        <div id="prescriptions-tab" class="tab-content">
            <div class="space-y-6">
                @if(isset($prescriptions) && count($prescriptions) > 0)
                    @foreach($prescriptions as $prescription)
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center mb-4">
                                        <div class="flex-shrink-0 h-12 w-12">
                                            <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center">
                                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <h3 class="text-lg font-medium text-gray-900">{{ $prescription->medication ?? 'Medication Name' }}</h3>
                                            <p class="text-sm text-gray-600">Prescribed by Dr. {{ $prescription->doctor_name ?? 'Doctor Name' }}</p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                        <div>
                                            <p class="text-sm font-medium text-gray-500">Dosage</p>
                                            <p class="text-sm text-gray-900">{{ $prescription->dosage ?? 'N/A' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-500">Frequency</p>
                                            <p class="text-sm text-gray-900">{{ $prescription->frequency ?? 'N/A' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-500">Duration</p>
                                            <p class="text-sm text-gray-900">{{ $prescription->duration ?? 'N/A' }}</p>
                                        </div>
                                    </div>

                                    @if(isset($prescription->instructions))
                                        <div class="mb-4">
                                            <p class="text-sm font-medium text-gray-500">Instructions</p>
                                            <p class="text-sm text-gray-900">{{ $prescription->instructions }}</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="ml-6 flex flex-col items-end">
                                    <span class="px-3 py-1 text-sm font-medium rounded-full mb-4
                                        {{ ($prescription->status ?? 'active') === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($prescription->status ?? 'active') }}
                                    </span>

                                    @if(($prescription->status ?? 'active') === 'active')
                                        <a href="{{ route('patient.pharmacy') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors inline-block">
                                            View in Pharmacy
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No prescriptions found</h3>
                        <p class="text-gray-600">You don't have any active prescriptions.</p>
                    </div>
                @endif
            </div>
        </div>



        <!-- Order History Tab -->
        <div id="orders-tab" class="tab-content hidden">
            <div class="space-y-4">
                @if($orderHistory && $orderHistory->count() > 0)
                    @foreach($orderHistory as $order)
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="text-lg font-medium text-gray-900">Order #{{ $order->order_number }}</h3>
                                    <p class="text-sm text-gray-600">{{ $order->ordered_at->format('M d, Y') }}</p>
                                </div>
                                <div class="flex flex-col items-end space-y-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $order->status_color }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $order->payment_status_color }}">
                                        Payment: {{ ucfirst($order->payment_status) }}
                                    </span>
                                </div>
                            </div>

                            <div class="border-t border-gray-200 pt-4">
                                <p class="text-sm text-gray-600 mb-2">Items:</p>
                                <div class="space-y-2">
                                    @foreach($order->items as $item)
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="text-gray-900 font-medium">{{ $item->medicine_name }}</p>
                                                <p class="text-sm text-gray-600">
                                                    {{ $item->medicine_strength }} {{ $item->medicine_dosage_form }} × {{ $item->quantity }}
                                                </p>
                                            </div>
                                            <span class="text-gray-900 font-medium">{{ $item->formatted_total_price }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="border-t border-gray-200 mt-4 pt-4">
                                    <div class="space-y-1 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Subtotal:</span>
                                            <span class="text-gray-900">${{ number_format($order->subtotal, 2) }}</span>
                                        </div>
                                        @if($order->tax_amount > 0)
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Tax:</span>
                                                <span class="text-gray-900">${{ number_format($order->tax_amount, 2) }}</span>
                                            </div>
                                        @endif
                                        @if($order->shipping_amount > 0)
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Shipping:</span>
                                                <span class="text-gray-900">${{ number_format($order->shipping_amount, 2) }}</span>
                                            </div>
                                        @endif
                                        <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                                            <span class="text-lg font-semibold text-gray-900">Total:</span>
                                            <span class="text-lg font-semibold text-gray-900">{{ $order->formatted_total }}</span>
                                        </div>
                                    </div>
                                </div>

                                @if($order->notes)
                                    <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                                        <p class="text-sm text-gray-600"><strong>Notes:</strong> {{ $order->notes }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 10H4L5 9z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No orders yet</h3>
                        <p class="mt-1 text-sm text-gray-500">Start by purchasing medicines from our pharmacy.</p>
                        <div class="mt-6">
                            <a href="{{ route('patient.pharmacy') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                Browse Pharmacy
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Stripe Payment Modal -->
<div id="payment-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Complete Your Purchase</h3>
                <button id="close-modal" class="text-gray-400 hover:text-gray-600">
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

                <button type="submit" id="submit-payment" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-4 rounded-md transition-colors">
                    <span id="button-text">Complete Purchase</span>
                    <div id="spinner" class="hidden">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Processing...
                    </div>
                </button>
            </form>
        </div>
    </div>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const tabName = button.getAttribute('data-tab');

            // Remove active class from all buttons and contents
            tabButtons.forEach(btn => {
                btn.classList.remove('active', 'border-purple-500', 'text-purple-600');
                btn.classList.add('border-transparent', 'text-gray-500');
            });
            tabContents.forEach(content => content.classList.add('hidden'));

            // Add active class to clicked button and show corresponding content
            button.classList.add('active', 'border-purple-500', 'text-purple-600');
            button.classList.remove('border-transparent', 'text-gray-500');
            document.getElementById(tabName + '-tab').classList.remove('hidden');
        });
    });

    // Quantity controls
    document.querySelectorAll('.quantity-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const action = this.getAttribute('data-action');
            const input = this.parentNode.querySelector('.quantity-input');
            let value = parseInt(input.value);
            const max = parseInt(input.getAttribute('max'));

            if (action === 'increase' && value < max) {
                input.value = value + 1;
            } else if (action === 'decrease' && value > 1) {
                input.value = value - 1;
            }
        });
    });

    // Stripe integration
    console.log('Stripe Key:', '{{ $stripeKey }}'); // Debug log
    const stripe = Stripe('{{ $stripeKey }}');
    const elements = stripe.elements();
    const cardElement = elements.create('card');
    cardElement.mount('#card-element');

    const modal = document.getElementById('payment-modal');
    const closeModal = document.getElementById('close-modal');
    const form = document.getElementById('payment-form');

    // Handle payment modal
    document.querySelectorAll('.order-medication-btn, .buy-now-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            console.log('Buy now button clicked (prescriptions)'); // Debug log

            const productName = this.getAttribute('data-product') || this.getAttribute('data-medication');
            const price = this.getAttribute('data-price');
            const medicineId = this.getAttribute('data-medicine-id') || this.getAttribute('data-prescription-id');
            const cardQuantity = this.closest('.bg-white').querySelector('.quantity-input')?.value || 1;
            const maxStock = 10; // Default max for prescriptions

            console.log('Button data (prescriptions):', { productName, price, medicineId, cardQuantity }); // Debug log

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

        console.log('Form submitted (prescriptions)'); // Debug log

        const quantityInput = document.getElementById('quantity');
        const quantity = parseInt(quantityInput.value) || 1;
        const medicineId = form.getAttribute('data-medicine-id');
        const medicineName = form.getAttribute('data-medicine-name');

        console.log('Form data (prescriptions):', { quantity, medicineId, medicineName }); // Debug log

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
            const response = await fetch('/patient/purchase-prescription', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    prescription_id: medicineId,
                    quantity: quantity,
                    payment_method_id: paymentMethod.id
                })
            });

            console.log('Response status (prescriptions):', response.status);

            if (!response.ok) {
                const errorText = await response.text();
                console.error('Server error response (prescriptions):', errorText);
                throw new Error(`Server error: ${response.status} - ${errorText}`);
            }

            const result = await response.json();
            console.log('Response data (prescriptions):', result);

            if (result.success) {
                showSuccess('Payment Successful', 'Your order has been placed successfully!');
                modal.classList.add('hidden');
                cardElement.clear();

                // Refresh page to show updated order history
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
            console.error('Payment error (prescriptions):', error);
            document.getElementById('card-errors').textContent = 'Payment error: ' + (error.message || 'An error occurred while processing your payment. Please try again.');
        } finally {
            // Reset button state
            const submitButton = form.querySelector('button[type="submit"]');
            submitButton.textContent = originalText;
            submitButton.disabled = false;
        }
    });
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

</script>

@endsection
