<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PatientController extends Controller
{
    
    public function index()
    {
        
    }

    
    public function dashboard()
    {
        $patientId = auth()->id();

        $upcomingAppointments = Appointment::where('patient_id', $patientId)
            ->where('appointment_date', '>=', Carbon::today())
            ->count();

        $activePrescriptions = Prescription::where('patient_id', $patientId)
            ->where('status', 'active')
            ->count();

        $lastVisit = Appointment::where('patient_id', $patientId)
            ->where('status', 'completed')
            ->orderBy('appointment_date', 'desc')
            ->first();

        $nextAppointments = Appointment::with('doctor')
            ->where('patient_id', $patientId)
            ->where('appointment_date', '>=', Carbon::today())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->limit(3)
            ->get()
            ->map(function ($appointment) {
                return (object) [
                    'doctor_name' => $appointment->doctor->name,
                    'appointment_type' => $appointment->appointment_type,
                    'date' => $appointment->appointment_date->format('Y-m-d'),
                    'time' => $appointment->appointment_time
                ];
            });

        $recentPrescriptions = Prescription::with('doctor')
            ->where('patient_id', $patientId)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($prescription) {
                return (object) [
                    'medication' => $prescription->medication,
                    'dosage' => $prescription->dosage,
                    'doctor_name' => $prescription->doctor->name,
                    'date' => $prescription->prescribed_date->format('Y-m-d'),
                    'status' => $prescription->status
                ];
            });

        $data = [
            'upcomingAppointments' => $upcomingAppointments,
            'activePrescriptions' => $activePrescriptions,
            'lastVisit' => $lastVisit ? $lastVisit->appointment_date->format('Y-m-d') : 'Never',
            'healthScore' => 85,
            'nextAppointments' => $nextAppointments,
            'recentPrescriptions' => $recentPrescriptions
        ];

        return view('patient.dashboard', $data);
    }

    
    public function appointments()
    {
        $patientId = auth()->id();

        $upcomingAppointments = Appointment::where('patient_id', $patientId)
            ->where('appointment_date', '>=', Carbon::today())
            ->count();

        $pendingAppointments = Appointment::where('patient_id', $patientId)
            ->where('status', 'pending')
            ->count();

        $completedAppointments = Appointment::where('patient_id', $patientId)
            ->where('status', 'completed')
            ->count();

        $totalAppointments = Appointment::where('patient_id', $patientId)->count();

        $appointments = Appointment::with('doctor')
            ->where('patient_id', $patientId)
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->get()
            ->map(function ($appointment) {
                return (object) [
                    'id' => $appointment->id,
                    'doctor_id' => $appointment->doctor_id,
                    'doctor_name' => $appointment->doctor->name,
                    'doctor_specialty' => $appointment->doctor->specialty,
                    'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
                    'appointment_time' => $appointment->appointment_time,
                    'appointment_type' => $appointment->appointment_type,
                    'status' => $appointment->status,
                    'notes' => $appointment->notes ?? 'No notes',
                    'symptoms' => $appointment->symptoms ?? 'No symptoms recorded'
                ];
            });

        
        $doctors = User::where('role', 'doctor')->orderBy('name')->get();

        $data = [
            'upcomingAppointments' => $upcomingAppointments,
            'pendingAppointments' => $pendingAppointments,
            'completedAppointments' => $completedAppointments,
            'totalAppointments' => $totalAppointments,
            'appointments' => $appointments,
            'doctors' => $doctors
        ];

        return view('patient.appointments', $data);
    }

    
    public function prescriptions()
    {
        $patientId = auth()->id();

        $activePrescriptions = Prescription::where('patient_id', $patientId)
            ->where('status', 'active')
            ->count();

        $availableToOrder = Prescription::where('patient_id', $patientId)
            ->where('status', 'active')
            ->where('refills_remaining', '>', 0)
            ->count();

        
        $totalOrders = \App\Models\Order::where('patient_id', $patientId)->count();

        
        $totalSpentOnOrders = \App\Models\Order::where('patient_id', $patientId)
            ->sum('total_amount');

        $prescriptions = Prescription::with('doctor')
            ->where('patient_id', $patientId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($prescription) {
                return (object) [
                    'medication' => $prescription->medication,
                    'dosage' => $prescription->dosage,
                    'frequency' => $prescription->frequency,
                    'duration' => $prescription->duration,
                    'doctor_name' => $prescription->doctor->name,
                    'prescribed_date' => $prescription->prescribed_date->format('Y-m-d'),
                    'end_date' => $prescription->end_date ? $prescription->end_date->format('Y-m-d') : 'N/A',
                    'status' => $prescription->status,
                    'instructions' => $prescription->instructions,
                    'refills_remaining' => $prescription->refills_remaining,
                    'price' => number_format($prescription->price, 2)
                ];
            });

        
        $orderHistory = \App\Models\Order::where('patient_id', auth()->id())
            ->with(['items.medicine'])
            ->orderBy('ordered_at', 'desc')
            ->get();

        $data = [
            'activePrescriptions' => $activePrescriptions,
            'availableToOrder' => $availableToOrder,
            'totalOrders' => $totalOrders,
            'totalSpentOnOrders' => $totalSpentOnOrders,
            'prescriptions' => $prescriptions,
            'orderHistory' => $orderHistory,
            'stripeKey' => env('STRIPE_KEY')
        ];

        return view('patient.prescriptions', $data);
    }

    
    public function pharmacy()
    {
        
        $medicines = Medicine::where('status', 'active')
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get()
            ->map(function ($medicine) {
                
                $medicine->image_url = $medicine->getImageUrl(); 
                $medicine->formatted_price = number_format($medicine->unit_price, 2);
                $medicine->is_low_stock = $medicine->isLowStock();
                $medicine->is_expired = $medicine->isExpired();
                return $medicine;
            });

        
        $categories = $medicines->pluck('category')->unique()->filter()->sort()->values();

        $data = [
            'medicines' => $medicines,
            'categories' => $categories,
            'totalMedicines' => $medicines->count(),
            'availableCategories' => $categories->count(),
            'prescriptionRequired' => $medicines->where('prescription_required', true)->count(),
            'overTheCounter' => $medicines->where('prescription_required', false)->count(),
            'stripeKey' => env('STRIPE_KEY')
        ];

        return view('patient.pharmacy', $data);
    }

    
    public function calendar()
    {
        return view('patient.calendar');
    }

    
    public function profile()
    {
        
        $data = [
            'patient' => (object) [
                'phone' => '',
                'date_of_birth' => '',
                'gender' => '',
                'blood_type' => '',
                'height' => '',
                'weight' => '',
                'address' => '',
                'emergency_contact_name' => '',
                'emergency_contact_phone' => '',
                'allergies' => '',
                'current_medications' => '',
                'medical_conditions' => '',
                'last_visit' => 'Never'
            ]
        ];

        return view('patient.profile', $data);
    }

    
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'age' => 'required|integer|min:1|max:120',
            'gender' => 'required|in:male,female,other',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'blood_type' => 'nullable|string|max:5',
            'height' => 'nullable|integer|min:50|max:250',
            'weight' => 'nullable|integer|min:20|max:300',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
        ]);

        
        $user->update($request->only([
            'name', 'email', 'age', 'gender', 'phone', 'address', 'blood_type',
            'height', 'weight', 'emergency_contact_name', 'emergency_contact_phone'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully!'
        ]);
    }

    
    public function updateMedicalHistory(Request $request)
    {
        $user = auth()->user();

        
        $request->validate([
            'allergies' => 'nullable|string|max:1000',
            'medical_conditions' => 'nullable|string|max:1000',
        ]);

        
        $user->update($request->only(['allergies', 'medical_conditions']));

        return response()->json([
            'success' => true,
            'message' => 'Medical history updated successfully!'
        ]);
    }

    
    public function storeAppointment(Request $request)
    {
        
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'appointment_type' => 'required|string|max:255',
            'symptoms' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
        ]);

        
        $appointment = Appointment::create([
            'patient_id' => auth()->id(),
            'doctor_id' => $request->doctor_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'appointment_type' => $request->appointment_type,
            'status' => 'pending',
            'symptoms' => $request->symptoms,
            'notes' => $request->notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Appointment booked successfully! Your appointment is pending confirmation.',
            'appointment' => $appointment
        ]);
    }

    
    public function cancelAppointment($id)
    {
        $appointment = Appointment::where('patient_id', auth()->id())->findOrFail($id);

        
        if (!in_array($appointment->status, ['pending', 'confirmed'])) {
            return response()->json([
                'success' => false,
                'message' => 'This appointment cannot be cancelled.'
            ], 400);
        }

        $appointment->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Appointment cancelled successfully!'
        ]);
    }

    
    public function create()
    {
        
    }

    
    public function store(Request $request)
    {
        
    }

    
    public function show(Patient $patient)
    {
        
    }

    
    public function edit(Patient $patient)
    {
        
    }

    
    public function update(Request $request, Patient $patient)
    {
        
    }

    
    public function destroy(Patient $patient)
    {
        
    }
}
