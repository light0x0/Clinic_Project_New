@extends('layouts.main')
@section('middle')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="  mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Payment Management</h1>
                <p class="mt-2 text-gray-600">Manage payments, refunds, and Stripe integration</p>
            </div>

        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Payments</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $totalPayments }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Successful</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $successfulPayments }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-yellow-100 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Pending</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $pendingPayments }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Revenue</p>
                        <p class="text-2xl font-semibold text-gray-900">${{ number_format($totalRevenue, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenue Summary -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Revenue Summary</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-600">Monthly Revenue</p>
                    <p class="text-3xl font-bold text-green-600">${{ number_format($monthlyRevenue, 2) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Failed Payments</p>
                    <p class="text-3xl font-bold text-red-600">{{ $failedPayments }}</p>
                </div>
            </div>
        </div>

        <!-- Payments Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">All Payments</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $payment->patient_name }}</div>
                                @if($payment->appointment_date)
                                    <div class="text-sm text-gray-500">Appointment: {{ $payment->appointment_date }}</div>
                                @endif
                                @if($payment->prescription_medication)
                                    <div class="text-sm text-gray-500">Prescription: {{ $payment->prescription_medication }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $payment->formatted_amount }}</div>
                                <div class="text-sm text-gray-500">{{ strtoupper($payment->currency) }}</div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($payment->status === 'succeeded')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Successful
                                    </span>
                                @elseif($payment->status === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Pending
                                    </span>
                                @elseif($payment->status === 'failed')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Failed
                                    </span>
                                @elseif($payment->status === 'refunded')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Refunded
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ ucfirst($payment->payment_method ?? 'N/A') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $payment->paid_at ?? $payment->created_at }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                @if($payment->status === 'succeeded')
                                    <button onclick="showRefundModal({{ json_encode($payment) }})" class="text-red-600 hover:text-red-900">Refund</button>
                                @else
                                    <span class="text-gray-400">No actions</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $payments->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Refund Modal -->
<div id="refund-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium text-gray-900">Process Refund</h3>
            <button id="close-refund-modal" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form id="refund-form">
            @csrf
            <input type="hidden" id="payment-id" name="payment_id">

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Payment Details</label>
                <div class="bg-gray-50 p-3 rounded-md">
                    <p class="text-sm"><strong>Patient:</strong> <span id="refund-patient-name"></span></p>
                    <p class="text-sm"><strong>Amount:</strong> <span id="refund-amount-display"></span></p>
                    <p class="text-sm"><strong>Type:</strong> <span id="refund-payment-type"></span></p>
                </div>
            </div>

            <div class="mb-4">
                <label for="refund_amount" class="block text-sm font-medium text-gray-700 mb-1">Refund Amount *</label>
                <input type="number" id="refund_amount" name="refund_amount" step="0.01" min="0.01" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                <p class="text-xs text-gray-500 mt-1">Maximum refundable amount: <span id="max-refund-amount"></span></p>
            </div>

            <div class="mb-6">
                <label for="refund_reason" class="block text-sm font-medium text-gray-700 mb-1">Reason (Optional)</label>
                <textarea id="refund_reason" name="reason" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                          placeholder="Enter reason for refund..."></textarea>
            </div>

            <div class="flex justify-end space-x-3">
                <button type="button" id="cancel-refund-btn" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Process Refund</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const refundModal = document.getElementById('refund-modal');
    const closeRefundModal = document.getElementById('close-refund-modal');
    const cancelRefundBtn = document.getElementById('cancel-refund-btn');
    const refundForm = document.getElementById('refund-form');

    // Close modal
    closeRefundModal.addEventListener('click', () => {
        refundModal.classList.add('hidden');
    });

    cancelRefundBtn.addEventListener('click', () => {
        refundModal.classList.add('hidden');
    });

    // Handle refund form submission
    refundForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(refundForm);
        const paymentId = document.getElementById('payment-id').value;

        try {
            const response = await fetch(`/admin/payments/${paymentId}/refund`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const result = await response.json();

            if (result.success) {
                showSuccess('Refund Processed', result.message);
                refundModal.classList.add('hidden');
                setTimeout(() => location.reload(), 1500);
            } else {
                showError('Refund Error', result.message);
            }
        } catch (error) {
            console.error('Error:', error);
            showError('Error', 'An error occurred while processing the refund.');
        }
    });
});

function showRefundModal(payment) {
    const modal = document.getElementById('refund-modal');

    // Populate modal with payment data
    document.getElementById('payment-id').value = payment.id;
    document.getElementById('refund-patient-name').textContent = payment.patient_name;
    document.getElementById('refund-amount-display').textContent = payment.formatted_amount;
    document.getElementById('refund-payment-type').textContent = payment.payment_type;
    document.getElementById('max-refund-amount').textContent = payment.formatted_amount;

    // Set max refund amount
    document.getElementById('refund_amount').max = payment.amount;
    document.getElementById('refund_amount').value = payment.amount;

    // Show modal
    modal.classList.remove('hidden');
}
</script>

@endsection
