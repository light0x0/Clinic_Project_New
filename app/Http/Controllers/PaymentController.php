<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
    }

    
    public function processMedicinePurchase(Request $request)
    {
        try {
            Log::info('Payment request received', $request->all());

            $request->validate([
                'medicine_id' => 'required|exists:medicines,id',
                'quantity' => 'required|integer|min:1',
                'payment_method_id' => 'required|string',
            ]);

            Log::info('Payment validation passed');

            $medicine = Medicine::findOrFail($request->medicine_id);
            $quantity = $request->quantity;

            
            if ($medicine->stock_quantity < $quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock. Only ' . $medicine->stock_quantity . ' items available.'
                ], 400);
            }

            
            $subtotal = $medicine->unit_price * $quantity;
            $taxAmount = $subtotal * 0.08; 
            $shippingAmount = $subtotal >= 50 ? 0 : 5.99; 
            $totalAmount = $subtotal + $taxAmount + $shippingAmount;

            DB::beginTransaction();

            try {
                
                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'patient_id' => auth()->id(),
                    'subtotal' => $subtotal,
                    'tax_amount' => $taxAmount,
                    'shipping_amount' => $shippingAmount,
                    'total_amount' => $totalAmount,
                    'status' => 'pending',
                    'payment_status' => 'pending',
                    'ordered_at' => now(),
                ]);

                
                OrderItem::create([
                    'order_id' => $order->id,
                    'medicine_id' => $medicine->id,
                    'medicine_name' => $medicine->name,
                    'medicine_strength' => $medicine->strength,
                    'medicine_dosage_form' => $medicine->dosage_form,
                    'quantity' => $quantity,
                    'unit_price' => $medicine->unit_price,
                    'total_price' => $subtotal,
                ]);

                
                $paymentIntent = PaymentIntent::create([
                    'amount' => round($totalAmount * 100), 
                    'currency' => 'usd',
                    'payment_method' => $request->payment_method_id,
                    'confirmation_method' => 'manual',
                    'confirm' => true,
                    'return_url' => route('patient.pharmacy'),
                    'metadata' => [
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                        'patient_id' => auth()->id(),
                        'medicine_name' => $medicine->name,
                        'quantity' => $quantity,
                    ],
                ]);

                
                $order->update([
                    'stripe_payment_intent_id' => $paymentIntent->id,
                    'payment_method' => 'stripe',
                ]);

                
                Payment::create([
                    'patient_id' => auth()->id(),
                    'stripe_payment_intent_id' => $paymentIntent->id,
                    'amount' => $totalAmount,
                    'currency' => 'USD',
                    'payment_type' => 'other',
                    'status' => $paymentIntent->status,
                    'payment_method' => 'card',
                    'description' => "Medicine purchase: {$medicine->name} x{$quantity}",
                    'stripe_metadata' => $paymentIntent->metadata->toArray(),
                ]);

                if ($paymentIntent->status === 'succeeded') {
                    
                    $order->update([
                        'status' => 'confirmed',
                        'payment_status' => 'paid',
                    ]);

                    
                    $medicine->decrement('stock_quantity', $quantity);

                    
                    Payment::where('stripe_payment_intent_id', $paymentIntent->id)
                        ->update([
                            'status' => 'succeeded',
                            'paid_at' => now(),
                        ]);

                    DB::commit();

                    return response()->json([
                        'success' => true,
                        'message' => 'Payment successful! Your order has been confirmed.',
                        'order' => $order->load('items'),
                        'payment_intent' => $paymentIntent,
                    ]);

                } elseif ($paymentIntent->status === 'requires_action') {
                    DB::commit();

                    return response()->json([
                        'success' => false,
                        'requires_action' => true,
                        'payment_intent' => $paymentIntent,
                        'order' => $order,
                    ]);

                } else {
                    
                    $order->update([
                        'status' => 'cancelled',
                        'payment_status' => 'failed',
                    ]);

                    Payment::where('stripe_payment_intent_id', $paymentIntent->id)
                        ->update(['status' => 'failed']);

                    DB::commit();

                    return response()->json([
                        'success' => false,
                        'message' => 'Payment failed. Please try again.',
                        'payment_intent' => $paymentIntent,
                    ], 400);
                }

            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }

        } catch (\Stripe\Exception\CardException $e) {
            Log::error('Stripe card error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Payment failed: ' . $e->getError()->message,
            ], 400);

        } catch (\Exception $e) {
            Log::error('Medicine purchase error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Payment error: ' . $e->getMessage(),
            ], 500);
        }
    }

    
    public function processPrescriptionPurchase(Request $request)
    {
        try {
            Log::info('Prescription payment request received', $request->all());

            $request->validate([
                'prescription_id' => 'required|exists:prescriptions,id',
                'quantity' => 'required|integer|min:1',
                'payment_method_id' => 'required|string',
            ]);

            Log::info('Prescription payment validation passed');

            $prescription = \App\Models\Prescription::findOrFail($request->prescription_id);
            $quantity = $request->quantity;

            
            if ($prescription->patient_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access to prescription.',
                ], 403);
            }

            
            $unitPrice = $prescription->price ?? 25.99;
            $subtotal = $unitPrice * $quantity;
            $taxRate = 0.08; 
            $taxAmount = $subtotal * $taxRate;
            $shippingAmount = 5.99;
            $totalAmount = $subtotal + $taxAmount + $shippingAmount;

            DB::beginTransaction();

            try {
                
                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'patient_id' => auth()->id(),
                    'subtotal' => $subtotal,
                    'tax_amount' => $taxAmount,
                    'shipping_amount' => $shippingAmount,
                    'total_amount' => $totalAmount,
                    'status' => 'pending',
                    'shipping_address' => json_encode([
                        'name' => auth()->user()->name,
                        'email' => auth()->user()->email,
                        'address' => 'Default shipping address'
                    ])
                ]);

                
                OrderItem::create([
                    'order_id' => $order->id,
                    'medicine_name' => $prescription->medication,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $subtotal,
                ]);

                
                $paymentIntent = PaymentIntent::create([
                    'amount' => round($totalAmount * 100), 
                    'currency' => 'usd',
                    'payment_method' => $request->payment_method_id,
                    'confirmation_method' => 'manual',
                    'confirm' => true,
                    'return_url' => url('/patient/prescriptions'),
                    'metadata' => [
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                        'patient_id' => auth()->id(),
                        'prescription_id' => $prescription->id,
                        'medication_name' => $prescription->medication,
                        'quantity' => $quantity,
                    ],
                ]);

                
                Payment::create([
                    'patient_id' => auth()->id(),
                    'prescription_id' => $prescription->id,
                    'stripe_payment_intent_id' => $paymentIntent->id,
                    'amount' => $totalAmount,
                    'currency' => 'USD',
                    'payment_type' => 'prescription',
                    'status' => $paymentIntent->status,
                    'payment_method' => 'card',
                    'description' => "Prescription purchase: {$prescription->medication} x{$quantity}",
                    'stripe_metadata' => $paymentIntent->metadata->toArray(),
                ]);

                if ($paymentIntent->status === 'requires_action') {
                    DB::commit();
                    return response()->json([
                        'success' => false,
                        'requires_action' => true,
                        'payment_intent' => [
                            'id' => $paymentIntent->id,
                            'client_secret' => $paymentIntent->client_secret,
                        ],
                    ]);
                }

                if ($paymentIntent->status === 'succeeded') {
                    
                    $order->update(['status' => 'confirmed']);

                    
                    $prescription->update(['status' => 'filled']);

                    DB::commit();

                    return response()->json([
                        'success' => true,
                        'message' => 'Prescription purchase completed successfully!',
                        'order_number' => $order->order_number,
                    ]);
                }

                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Payment was not successful. Please try again.',
                ], 400);

            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }

        } catch (\Stripe\Exception\CardException $e) {
            Log::error('Stripe card error (prescription): ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Payment failed: ' . $e->getError()->message,
            ], 400);

        } catch (\Exception $e) {
            Log::error('Prescription purchase error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Payment error: ' . $e->getMessage(),
            ], 500);
        }
    }

    
    public function confirmPaymentIntent(Request $request)
    {
        try {
            $request->validate([
                'payment_intent_id' => 'required|string',
            ]);

            $paymentIntent = PaymentIntent::retrieve($request->payment_intent_id);
            
            if ($paymentIntent->status === 'succeeded') {
                
                $order = Order::where('stripe_payment_intent_id', $paymentIntent->id)->first();
                
                if ($order) {
                    $order->update([
                        'status' => 'confirmed',
                        'payment_status' => 'paid',
                    ]);

                    
                    foreach ($order->items as $item) {
                        $medicine = Medicine::find($item->medicine_id);
                        if ($medicine) {
                            $medicine->decrement('stock_quantity', $item->quantity);
                        }
                    }

                    
                    Payment::where('stripe_payment_intent_id', $paymentIntent->id)
                        ->update([
                            'status' => 'succeeded',
                            'paid_at' => now(),
                        ]);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Payment confirmed successfully!',
                    'order' => $order->load('items'),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Payment confirmation failed.',
            ], 400);

        } catch (\Exception $e) {
            Log::error('Payment confirmation error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while confirming payment.',
            ], 500);
        }
    }
}
