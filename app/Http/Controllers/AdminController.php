<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\Medicine;
use App\Models\Payment;
use App\Models\ClinicSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\DoctorAccountCreated;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Stripe\Stripe;

class AdminController extends Controller
{
    public function index()
    {
    }

    public function dashboard()
    {
        $totalPatients = User::where('role', 'patient')->count();
        $totalDoctors = User::where('role', 'doctor')->count();
        $totalMedicines = Medicine::count();
        $todayAppointments = Appointment::whereDate('appointment_date', Carbon::today())->count();

        
        $todaysAppointments = Appointment::with(['patient', 'doctor'])
            ->whereDate('appointment_date', Carbon::today())
            ->orderBy('appointment_time', 'asc')
            ->get()
            ->map(function ($appointment) {
                return (object) [
                    'id' => $appointment->id,
                    'patient' => (object) [
                        'name' => $appointment->patient->name,
                        'email' => $appointment->patient->email
                    ],
                    'doctor' => (object) [
                        'name' => $appointment->doctor->name,
                        'specialty' => $appointment->doctor->specialty ?? 'General Practice'
                    ],
                    'appointment_time' => Carbon::parse($appointment->appointment_time)->format('h:i A'),
                    'appointment_type' => $appointment->appointment_type ?? 'Consultation',
                    'status' => $appointment->status,
                    'symptoms' => $appointment->symptoms,
                    'notes' => $appointment->notes
                ];
            });

        $monthlyRevenue = Prescription::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('price');

        $yearlyRevenue = Prescription::whereYear('created_at', Carbon::now()->year)
            ->sum('price');

        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $completedAppointments = Appointment::where('status', 'completed')->count();
        $cancelledAppointments = Appointment::where('status', 'cancelled')->count();
        $weeklyAppointments = Appointment::whereBetween('appointment_date', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->count();

        $lowStockMedicines = Medicine::lowStock()->count();
        $expiredMedicines = Medicine::expired()->count();
        $nearExpiryMedicines = Medicine::nearExpiry()->count();

        
        $patientsByGender = User::where('role', 'patient')
            ->selectRaw('gender, COUNT(*) as count')
            ->groupBy('gender')
            ->pluck('count', 'gender')
            ->toArray();

        $patientsByAgeGroup = User::where('role', 'patient')
            ->whereNotNull('age')
            ->get()
            ->groupBy(function ($patient) {
                if ($patient->age < 18) return '0-17';
                if ($patient->age < 30) return '18-29';
                if ($patient->age < 50) return '30-49';
                if ($patient->age < 65) return '50-64';
                return '65+';
            })
            ->map->count()
            ->toArray();

        
        $doctorStats = User::where('role', 'doctor')
            ->withCount([
                'doctorAppointments as total_appointments',
                'doctorAppointments as completed_appointments' => function ($query) {
                    $query->where('status', 'completed');
                },
                'doctorPrescriptions as total_prescriptions'
            ])
            ->get()
            ->map(function ($doctor) {
                return [
                    'name' => $doctor->name,
                    'specialty' => $doctor->specialty,
                    'total_appointments' => $doctor->total_appointments,
                    'completed_appointments' => $doctor->completed_appointments,
                    'total_prescriptions' => $doctor->total_prescriptions,
                    'completion_rate' => $doctor->total_appointments > 0
                        ? round(($doctor->completed_appointments / $doctor->total_appointments) * 100, 1)
                        : 0
                ];
            });

        
        $appointmentTrends = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $appointmentTrends[] = [
                'month' => $month->format('M Y'),
                'count' => Appointment::whereMonth('appointment_date', $month->month)
                    ->whereYear('appointment_date', $month->year)
                    ->count()
            ];
        }

        
        $revenueTrends = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $revenueTrends[] = [
                'month' => $month->format('M Y'),
                'revenue' => Prescription::whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->sum('price')
            ];
        }

        
        $recentAppointments = Appointment::with(['patient', 'doctor'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($appointment) {
                return (object) [
                    'patient_name' => $appointment->patient->name,
                    'doctor_name' => $appointment->doctor->name,
                    'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
                    'status' => $appointment->status
                ];
            });

        
        $recentActivity = collect();

        
        $recentUsers = User::where('role', 'patient')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($user) {
                return (object) [
                    'type' => 'user_registered',
                    'message' => "New patient registered: {$user->name}",
                    'time' => $user->created_at,
                    'color' => 'blue'
                ];
            });

        
        $recentAppointmentActivity = Appointment::with(['patient', 'doctor'])
            ->where('status', 'completed')
            ->orderBy('updated_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($appointment) {
                return (object) [
                    'type' => 'appointment_completed',
                    'message' => "Appointment completed: {$appointment->patient->name} with Dr. {$appointment->doctor->name}",
                    'time' => $appointment->updated_at,
                    'color' => 'green'
                ];
            });

        
        $recentPrescriptions = Prescription::with(['patient', 'doctor'])
            ->orderBy('created_at', 'desc')
            ->limit(2)
            ->get()
            ->map(function ($prescription) {
                return (object) [
                    'type' => 'prescription_created',
                    'message' => "New prescription: {$prescription->medication} for {$prescription->patient->name}",
                    'time' => $prescription->created_at,
                    'color' => 'purple'
                ];
            });

        
        $recentOrders = \App\Models\Order::with('patient')
            ->orderBy('created_at', 'desc')
            ->limit(2)
            ->get()
            ->map(function ($order) {
                return (object) [
                    'type' => 'order_placed',
                    'message' => "Order placed: {$order->patient->name} - $" . number_format($order->total_amount, 2),
                    'time' => $order->created_at,
                    'color' => 'orange'
                ];
            });

        
        $recentActivity = $recentUsers
            ->concat($recentAppointmentActivity)
            ->concat($recentPrescriptions)
            ->concat($recentOrders)
            ->sortByDesc('time')
            ->take(6)
            ->values();

        $data = [
            
            'totalPatients' => $totalPatients,
            'totalDoctors' => $totalDoctors,
            'totalMedicines' => $totalMedicines,
            'todayAppointments' => $todayAppointments,

            
            'monthlyRevenue' => $monthlyRevenue,
            'yearlyRevenue' => $yearlyRevenue,

            
            'pendingAppointments' => $pendingAppointments,
            'completedAppointments' => $completedAppointments,
            'cancelledAppointments' => $cancelledAppointments,
            'weeklyAppointments' => $weeklyAppointments,

            
            'lowStockMedicines' => $lowStockMedicines,
            'expiredMedicines' => $expiredMedicines,
            'nearExpiryMedicines' => $nearExpiryMedicines,

            
            'patientsByGender' => $patientsByGender,
            'patientsByAgeGroup' => $patientsByAgeGroup,
            'doctorStats' => $doctorStats,
            'appointmentTrends' => $appointmentTrends,
            'revenueTrends' => $revenueTrends,

            
            'recentAppointments' => $recentAppointments,
            'recentActivity' => $recentActivity,
            'todaysAppointments' => $todaysAppointments
        ];

        return view('admin.dashboard', $data);
    }

    
    public function patients()
    {
        $patients = User::where('role', 'patient')
            ->withCount(['appointments as visits_count'])
            ->get()
            ->map(function ($patient) {
                $lastAppointment = Appointment::where('patient_id', $patient->id)
                    ->orderBy('appointment_date', 'desc')
                    ->first();

                
                $patient->patient_id = 'P' . str_pad($patient->id, 3, '0', STR_PAD_LEFT);
                $patient->last_visit = $lastAppointment ? $lastAppointment->appointment_date->format('Y-m-d') : 'Never';
                $patient->status = 'active';

                return $patient;
            });

        $data = ['patients' => $patients];
        return view('admin.patients', $data);
    }

    
    public function doctors()
    {
        $doctors = User::where('role', 'doctor')
            ->withCount(['doctorAppointments as patients_count'])
            ->get()
            ->map(function ($doctor) {
                return (object) [
                    'id' => $doctor->id,
                    'name' => $doctor->name,
                    'specialty' => $doctor->specialty,
                    'email' => $doctor->email,
                    'phone' => $doctor->phone,
                    'age' => $doctor->age,
                    'gender' => $doctor->gender,
                    'experience' => $doctor->experience,
                    'address' => $doctor->address,
                    'bio' => $doctor->bio,
                    'patients_count' => $doctor->patients_count,
                    'status' => 'active'
                ];
            });

        $data = ['doctors' => $doctors];
        return view('admin.doctors', $data);
    }

    
    public function appointments()
    {
        $todayAppointments = Appointment::whereDate('appointment_date', Carbon::today())->count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $completedAppointments = Appointment::where('status', 'completed')->count();
        $cancelledAppointments = Appointment::where('status', 'cancelled')->count();

        $appointments = Appointment::with(['patient', 'doctor'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(20)
            ->through(function ($appointment) {
                return (object) [
                    'id' => $appointment->id,
                    'patient_id' => $appointment->patient_id,
                    'doctor_id' => $appointment->doctor_id,
                    'patient_name' => $appointment->patient->name,
                    'patient_phone' => $appointment->patient->phone,
                    'doctor_name' => $appointment->doctor->name,
                    'doctor_specialty' => $appointment->doctor->specialty,
                    'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
                    'appointment_time' => $appointment->appointment_time,
                    'appointment_type' => $appointment->appointment_type,
                    'status' => $appointment->status,
                    'notes' => $appointment->notes,
                    'symptoms' => $appointment->symptoms
                ];
            });

        
        $patients = User::where('role', 'patient')->orderBy('name')->get();
        $doctors = User::where('role', 'doctor')->orderBy('name')->get();

        $data = [
            'todayAppointments' => $todayAppointments,
            'pendingAppointments' => $pendingAppointments,
            'completedAppointments' => $completedAppointments,
            'cancelledAppointments' => $cancelledAppointments,
            'appointments' => $appointments,
            'patients' => $patients,
            'doctors' => $doctors
        ];

        return view('admin.appointments', $data);
    }

    
    public function storePatient(Request $request)
    {
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'age' => 'required|integer|min:1|max:120',
            'gender' => 'required|in:male,female,other',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'blood_type' => 'nullable|string|max:5',
            'height' => 'nullable|integer|min:50|max:250',
            'weight' => 'nullable|integer|min:20|max:300',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'allergies' => 'nullable|string|max:1000',
            'medical_conditions' => 'nullable|string|max:1000',
        ]);

        
        $patient = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password123'), 
            'role' => 'patient',
            'age' => $request->age,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'address' => $request->address,
            'blood_type' => $request->blood_type,
            'height' => $request->height,
            'weight' => $request->weight,
            'emergency_contact_name' => $request->emergency_contact_name,
            'emergency_contact_phone' => $request->emergency_contact_phone,
            'allergies' => $request->allergies,
            'medical_conditions' => $request->medical_conditions,
            'email_verified_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Patient created successfully!',
            'patient' => $patient
        ]);
    }

    
    public function updatePatient(Request $request, $id)
    {
        $patient = User::where('role', 'patient')->findOrFail($id);

        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'age' => 'required|integer|min:1|max:120',
            'gender' => 'required|in:male,female,other',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'blood_type' => 'nullable|string|max:5',
            'height' => 'nullable|integer|min:50|max:250',
            'weight' => 'nullable|integer|min:20|max:300',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'allergies' => 'nullable|string|max:1000',
            'medical_conditions' => 'nullable|string|max:1000',
        ]);

        
        $patient->update($request->only([
            'name', 'email', 'age', 'gender', 'phone', 'address', 'blood_type',
            'height', 'weight', 'emergency_contact_name', 'emergency_contact_phone',
            'allergies', 'medical_conditions'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Patient updated successfully!',
            'patient' => $patient
        ]);
    }

    
    public function deletePatient($id)
    {
        $patient = User::where('role', 'patient')->findOrFail($id);

        
        $patient->appointments()->delete();
        $patient->prescriptions()->delete();

        
        $patient->delete();

        return response()->json([
            'success' => true,
            'message' => 'Patient deleted successfully!'
        ]);
    }

    
    public function storeDoctor(Request $request)
    {
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'specialty' => 'required|string|max:255',
            'age' => 'required|integer|min:25|max:80',
            'gender' => 'required|in:male,female,other',
            'phone' => 'required|string|max:20',
            'experience' => 'required|integer|min:0|max:50',
            'address' => 'nullable|string|max:500',
            'bio' => 'nullable|string|max:1000',
        ]);

        
        $password = 'Doc' . rand(1000, 9999) . '!';

        
        $doctor = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($password),
            'role' => 'doctor',
            'specialty' => $request->specialty,
            'age' => $request->age,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'experience' => $request->experience,
            'address' => $request->address,
            'bio' => $request->bio,
            'email_verified_at' => now(),
        ]);

        
        try {
            Mail::to($doctor->email)->send(new DoctorAccountCreated($doctor, $password));
        } catch (\Exception $e) {
            
            \Log::error('Failed to send doctor welcome email: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Doctor created successfully! Welcome email sent to ' . $doctor->email,
            'doctor' => $doctor
        ]);
    }

    
    public function updateDoctor(Request $request, $id)
    {
        $doctor = User::where('role', 'doctor')->findOrFail($id);

        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'specialty' => 'required|string|max:255',
            'age' => 'required|integer|min:25|max:80',
            'gender' => 'required|in:male,female,other',
            'phone' => 'required|string|max:20',
            'experience' => 'required|integer|min:0|max:50',
            'address' => 'nullable|string|max:500',
            'bio' => 'nullable|string|max:1000',
        ]);

        
        $doctor->update($request->only([
            'name', 'email', 'specialty', 'age', 'gender', 'phone',
            'experience', 'address', 'bio'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Doctor updated successfully!',
            'doctor' => $doctor
        ]);
    }

    
    public function deleteDoctor($id)
    {
        $doctor = User::where('role', 'doctor')->findOrFail($id);

        
        $doctor->doctorAppointments()->delete();
        $doctor->doctorPrescriptions()->delete();

        
        $doctor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Doctor deleted successfully!'
        ]);
    }

    
    public function storeAppointment(Request $request)
    {
        
        $request->validate([
            'patient_id' => 'required|exists:users,id',
            'doctor_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'appointment_type' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'symptoms' => 'nullable|string|max:1000',
        ]);

        
        $appointment = Appointment::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'appointment_type' => $request->appointment_type,
            'status' => 'pending',
            'notes' => $request->notes,
            'symptoms' => $request->symptoms,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Appointment scheduled successfully!',
            'appointment' => $appointment
        ]);
    }

    
    public function updateAppointment(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        
        $request->validate([
            'patient_id' => 'required|exists:users,id',
            'doctor_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'appointment_type' => 'required|string|max:255',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'notes' => 'nullable|string|max:1000',
            'symptoms' => 'nullable|string|max:1000',
        ]);

        
        $appointment->update($request->only([
            'patient_id', 'doctor_id', 'appointment_date', 'appointment_time',
            'appointment_type', 'status', 'notes', 'symptoms'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Appointment updated successfully!',
            'appointment' => $appointment
        ]);
    }

    
    public function deleteAppointment($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Appointment deleted successfully!'
        ]);
    }

    
    public function medicines()
    {
        $totalMedicines = Medicine::count();
        $lowStockMedicines = Medicine::lowStock()->count();
        $expiredMedicines = Medicine::expired()->count();
        $nearExpiryMedicines = Medicine::nearExpiry()->count();

        $medicines = Medicine::orderBy('name')->paginate(20);

        $data = [
            'totalMedicines' => $totalMedicines,
            'lowStockMedicines' => $lowStockMedicines,
            'expiredMedicines' => $expiredMedicines,
            'nearExpiryMedicines' => $nearExpiryMedicines,
            'medicines' => $medicines
        ];

        return view('admin.medicines', $data);
    }

    
    public function storeMedicine(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'generic_name' => 'nullable|string|max:255',
                'brand_name' => 'nullable|string|max:255',
                'category' => 'nullable|string|max:255',
                'description' => 'nullable|string|max:1000',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'dosage_form' => 'required|string|max:255',
                'strength' => 'required|string|max:255',
                'unit_price' => 'required|numeric|min:0',
                'stock_quantity' => 'required|integer|min:0',
                'minimum_stock_level' => 'required|integer|min:0',
                'supplier' => 'nullable|string|max:255',
                'batch_number' => 'nullable|string|max:255',
                'manufacturing_date' => 'nullable|date',
                'expiry_date' => 'nullable|date|after:manufacturing_date',
                'storage_conditions' => 'nullable|string|max:255',
                'prescription_required' => 'nullable|boolean',
                'status' => 'required|in:active,inactive,discontinued',
                'side_effects' => 'nullable|string|max:1000',
                'contraindications' => 'nullable|string|max:1000',
                'usage_instructions' => 'nullable|string|max:1000',
            ]);

            $data = $request->all();

            
            $data['prescription_required'] = $request->has('prescription_required') && $request->prescription_required;

            
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->storeAs('medicines', $imageName, 'public');
                $data['image'] = $imageName;
            }

            $medicine = Medicine::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Medicine created successfully!',
                'medicine' => $medicine
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    
    public function updateMedicine(Request $request, $id)
    {
        $medicine = Medicine::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'generic_name' => 'nullable|string|max:255',
            'brand_name' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'dosage_form' => 'required|string|max:255',
            'strength' => 'required|string|max:255',
            'unit_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'minimum_stock_level' => 'required|integer|min:0',
            'supplier' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:255',
            'manufacturing_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:manufacturing_date',
            'storage_conditions' => 'nullable|string|max:255',
            'prescription_required' => 'nullable|boolean',
            'status' => 'required|in:active,inactive,discontinued',
            'side_effects' => 'nullable|string|max:1000',
            'contraindications' => 'nullable|string|max:1000',
            'usage_instructions' => 'nullable|string|max:1000',
        ]);

        $data = $request->all();

        
        if ($request->hasFile('image')) {
            
            if ($medicine->image && file_exists(public_path('storage/medicines/' . $medicine->image))) {
                unlink(public_path('storage/medicines/' . $medicine->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->storeAs('medicines', $imageName, 'public');
            $data['image'] = $imageName;
        }

        $medicine->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Medicine updated successfully!',
            'medicine' => $medicine
        ]);
    }

    
    public function deleteMedicine($id)
    {
        $medicine = Medicine::findOrFail($id);

        
        $activePrescriptions = Prescription::where('medication', $medicine->name)
            ->where('status', 'active')
            ->count();

        if ($activePrescriptions > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete medicine. It is currently used in active prescriptions.'
            ], 400);
        }

        $medicine->delete();

        return response()->json([
            'success' => true,
            'message' => 'Medicine deleted successfully!'
        ]);
    }

    
    public function exportPatientHistoryPdf($patientId)
    {
        $patient = User::where('role', 'patient')->findOrFail($patientId);

        
        $appointments = Appointment::with('doctor')
            ->where('patient_id', $patientId)
            ->orderBy('appointment_date', 'desc')
            ->get();

        
        $prescriptions = Prescription::with('doctor')
            ->where('patient_id', $patientId)
            ->orderBy('prescribed_date', 'desc')
            ->get();

        $data = [
            'patient' => $patient,
            'appointments' => $appointments,
            'prescriptions' => $prescriptions,
            'exportDate' => Carbon::now()->format('Y-m-d H:i:s')
        ];

        $pdf = Pdf::loadView('admin.exports.patient-history-pdf', $data);

        return $pdf->download('patient-history-' . $patient->name . '-' . Carbon::now()->format('Y-m-d') . '.pdf');
    }



    
    public function exportAllPatientsPdf(Request $request)
    {
        $query = User::where('role', 'patient');

        
        if ($request->has('gender') && $request->gender) {
            $query->where('gender', $request->gender);
        }

        if ($request->has('age_from') && $request->age_from) {
            $query->where('age', '>=', $request->age_from);
        }

        if ($request->has('age_to') && $request->age_to) {
            $query->where('age', '<=', $request->age_to);
        }

        $patients = $query->withCount(['appointments', 'prescriptions'])
            ->orderBy('name')
            ->get();

        $data = [
            'patients' => $patients,
            'filters' => $request->only(['gender', 'age_from', 'age_to']),
            'exportDate' => Carbon::now()->format('Y-m-d H:i:s')
        ];

        $pdf = Pdf::loadView('admin.exports.all-patients-pdf', $data);

        return $pdf->download('all-patients-' . Carbon::now()->format('Y-m-d') . '.pdf');
    }



    
    public function exportAppointmentsPdf(Request $request)
    {
        $query = Appointment::with(['patient', 'doctor']);

        
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('appointment_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('appointment_date', '<=', $request->date_to);
        }

        
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        
        if ($request->has('doctor_id') && $request->doctor_id) {
            $query->where('doctor_id', $request->doctor_id);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->get();

        $data = [
            'appointments' => $appointments,
            'filters' => $request->only(['date_from', 'date_to', 'status', 'doctor_id']),
            'exportDate' => Carbon::now()->format('Y-m-d H:i:s')
        ];

        $pdf = Pdf::loadView('admin.exports.appointments-pdf', $data);

        return $pdf->download('appointments-report-' . Carbon::now()->format('Y-m-d') . '.pdf');
    }

    
    public function exportRevenuePdf(Request $request)
    {
        $query = Prescription::with(['patient', 'doctor']);

        
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('prescribed_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('prescribed_date', '<=', $request->date_to);
        }

        $prescriptions = $query->orderBy('prescribed_date', 'desc')->get();

        $totalRevenue = $prescriptions->sum('price');
        $averageRevenue = $prescriptions->avg('price');

        
        $monthlyRevenue = $prescriptions->groupBy(function ($prescription) {
            return $prescription->prescribed_date->format('Y-m');
        })->map(function ($group) {
            return [
                'month' => $group->first()->prescribed_date->format('M Y'),
                'total' => $group->sum('price'),
                'count' => $group->count()
            ];
        });

        $data = [
            'prescriptions' => $prescriptions,
            'totalRevenue' => $totalRevenue,
            'averageRevenue' => $averageRevenue,
            'monthlyRevenue' => $monthlyRevenue,
            'filters' => $request->only(['date_from', 'date_to']),
            'exportDate' => Carbon::now()->format('Y-m-d H:i:s')
        ];

        $pdf = Pdf::loadView('admin.exports.revenue-pdf', $data);

        return $pdf->download('revenue-report-' . Carbon::now()->format('Y-m-d') . '.pdf');
    }

    
    public function exportMedicinesPdf()
    {
        $medicines = Medicine::orderBy('name')->get();

        $data = [
            'medicines' => $medicines,
            'exportDate' => Carbon::now()->format('Y-m-d H:i:s')
        ];

        $pdf = Pdf::loadView('admin.exports.medicines-pdf', $data);

        return $pdf->download('medicines-inventory-' . Carbon::now()->format('Y-m-d') . '.pdf');
    }



    
    public function exportLowStockPdf()
    {
        $medicines = Medicine::lowStock()->orderBy('name')->get();

        $data = [
            'medicines' => $medicines,
            'exportDate' => Carbon::now()->format('Y-m-d H:i:s')
        ];

        $pdf = Pdf::loadView('admin.exports.low-stock-pdf', $data);

        return $pdf->download('low-stock-medicines-' . Carbon::now()->format('Y-m-d') . '.pdf');
    }

    
    public function payments()
    {
        $totalPayments = Payment::count();
        $successfulPayments = Payment::successful()->count();
        $pendingPayments = Payment::pending()->count();
        $failedPayments = Payment::failed()->count();
        $totalRevenue = Payment::successful()->sum('amount');
        $monthlyRevenue = Payment::successful()
            ->whereMonth('paid_at', Carbon::now()->month)
            ->whereYear('paid_at', Carbon::now()->year)
            ->sum('amount');

        $payments = Payment::with(['patient', 'appointment', 'prescription'])
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->through(function ($payment) {
                return (object) [
                    'id' => $payment->id,
                    'patient_name' => $payment->patient->name,
                    'amount' => $payment->amount,
                    'formatted_amount' => $payment->formatted_amount,
                    'currency' => $payment->currency,
                    'payment_type' => $payment->payment_type,
                    'status' => $payment->status,
                    'payment_method' => $payment->payment_method,
                    'description' => $payment->description,
                    'paid_at' => $payment->paid_at ? $payment->paid_at->format('Y-m-d H:i:s') : null,
                    'created_at' => $payment->created_at->format('Y-m-d H:i:s'),
                    'appointment_date' => $payment->appointment ? $payment->appointment->appointment_date->format('Y-m-d') : null,
                    'prescription_medication' => $payment->prescription ? $payment->prescription->medication : null,
                ];
            });

        $data = [
            'totalPayments' => $totalPayments,
            'successfulPayments' => $successfulPayments,
            'pendingPayments' => $pendingPayments,
            'failedPayments' => $failedPayments,
            'totalRevenue' => $totalRevenue,
            'monthlyRevenue' => $monthlyRevenue,
            'payments' => $payments
        ];

        return view('admin.payments', $data);
    }





    
    public function refundPayment(Request $request, $paymentId)
    {
        $payment = Payment::findOrFail($paymentId);

        if (!$payment->isSuccessful()) {
            return response()->json([
                'success' => false,
                'message' => 'Only successful payments can be refunded.'
            ], 400);
        }

        $request->validate([
            'refund_amount' => 'required|numeric|min:0.01|max:' . $payment->amount,
            'reason' => 'nullable|string|max:500'
        ]);

        try {
            
            $stripeSecretKey = ClinicSetting::get('stripe_secret_key');
            if (!$stripeSecretKey) {
                throw new \Exception('Stripe secret key not configured.');
            }

            Stripe::setApiKey($stripeSecretKey);

            
            $refund = \Stripe\Refund::create([
                'payment_intent' => $payment->stripe_payment_intent_id,
                'amount' => $request->refund_amount * 100, 
                'reason' => 'requested_by_customer',
                'metadata' => [
                    'reason' => $request->reason ?? 'Admin refund',
                    'refunded_by' => auth()->user()->name
                ]
            ]);

            
            $payment->update([
                'status' => $request->refund_amount >= $payment->amount ? 'refunded' : 'succeeded',
                'refund_amount' => ($payment->refund_amount ?? 0) + $request->refund_amount,
                'refunded_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment refunded successfully!',
                'refund_id' => $refund->id
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Refund failed: ' . $e->getMessage()
            ], 500);
        }
    }

    
    public function create()
    {
        
    }

    
    public function store(Request $request)
    {
        
    }

    
    public function show(Admin $admin)
    {
        
    }

    
    public function edit(Admin $admin)
    {
        
    }

    
    public function update(Request $request, Admin $admin)
    {
        
    }

    
    public function destroy(Admin $admin)
    {
        
    }
}
