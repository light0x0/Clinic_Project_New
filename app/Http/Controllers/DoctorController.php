<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\AppointmentCreated;
use App\Mail\AppointmentUpdated;
use App\Mail\PrescriptionCreated;
use App\Mail\PatientAccountCreated;

class DoctorController extends Controller
{
    
    public function index()
    {
        
    }

    
    public function dashboard()
    {
        $doctorId = auth()->id();

        $myPatients = Appointment::where('doctor_id', $doctorId)
            ->distinct('patient_id')
            ->count('patient_id');

        $todayAppointments = Appointment::where('doctor_id', $doctorId)
            ->whereDate('appointment_date', Carbon::today())
            ->count();

        $pendingAppointments = Appointment::where('doctor_id', $doctorId)
            ->where('status', 'pending')
            ->count();

        $monthlyAppointments = Appointment::where('doctor_id', $doctorId)
            ->whereMonth('appointment_date', Carbon::now()->month)
            ->whereYear('appointment_date', Carbon::now()->year)
            ->count();

        $todaySchedule = Appointment::with('patient')
            ->where('doctor_id', $doctorId)
            ->whereDate('appointment_date', Carbon::today())
            ->orderBy('appointment_time')
            ->get()
            ->map(function ($appointment) {
                return (object) [
                    'patient_name' => $appointment->patient->name,
                    'appointment_type' => $appointment->appointment_type,
                    'time' => $appointment->appointment_time,
                    'status' => $appointment->status
                ];
            });

        $recentPatients = User::whereIn('id', function($query) use ($doctorId) {
                $query->select('patient_id')
                    ->from('appointments')
                    ->where('doctor_id', $doctorId)
                    ->orderBy('appointment_date', 'desc')
                    ->limit(5);
            })
            ->get()
            ->map(function ($patient) use ($doctorId) {
                $lastVisit = Appointment::where('patient_id', $patient->id)
                    ->where('doctor_id', $doctorId)
                    ->orderBy('appointment_date', 'desc')
                    ->first();

                return (object) [
                    'name' => $patient->name,
                    'age' => $patient->age,
                    'last_visit' => $lastVisit ? $lastVisit->appointment_date->format('Y-m-d') : 'Never'
                ];
            });

        $data = [
            'myPatients' => $myPatients,
            'todayAppointments' => $todayAppointments,
            'pendingAppointments' => $pendingAppointments,
            'monthlyAppointments' => $monthlyAppointments,
            'todaySchedule' => $todaySchedule,
            'recentPatients' => $recentPatients
        ];

        return view('doctor.dashboard', $data);
    }

    
    public function patients()
    {
        $doctorId = auth()->id();

        
        $patients = User::where('role', 'patient')
            ->get()
            ->map(function ($patient) use ($doctorId) {
                $appointmentsCount = Appointment::where('patient_id', $patient->id)
                    ->where('doctor_id', $doctorId)
                    ->count();

                $lastVisit = Appointment::where('patient_id', $patient->id)
                    ->where('doctor_id', $doctorId)
                    ->orderBy('appointment_date', 'desc')
                    ->first();

                return (object) [
                    'id' => $patient->id,
                    'name' => $patient->name,
                    'age' => $patient->age,
                    'gender' => $patient->gender,
                    'email' => $patient->email,
                    'phone' => $patient->phone,
                    'address' => $patient->address,
                    'blood_type' => $patient->blood_type,
                    'height' => $patient->height,
                    'weight' => $patient->weight,
                    'emergency_contact_name' => $patient->emergency_contact_name,
                    'emergency_contact_phone' => $patient->emergency_contact_phone,
                    'allergies' => $patient->allergies,
                    'medical_conditions' => $patient->medical_conditions,
                    'last_visit' => $lastVisit ? $lastVisit->appointment_date->format('Y-m-d') : 'Never',
                    'visits_count' => $appointmentsCount,
                    'status' => 'active',
                    'has_appointments' => $appointmentsCount > 0
                ];
            })
            ->sortByDesc('has_appointments');

        $data = ['patients' => $patients];
        return view('doctor.patients', $data);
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

        
        $password = 'Pat' . rand(1000, 9999) . '!';

        
        $patient = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($password),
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

        
        try {
            $doctor = auth()->user(); 
            Mail::to($patient->email)->send(new PatientAccountCreated($patient, $password, $doctor));
        } catch (\Exception $e) {
            
            \Log::error('Failed to send patient welcome email: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Patient created successfully! Welcome email sent to ' . $patient->email,
            'patient' => $patient
        ]);
    }

    
    public function appointments()
    {
        $doctorId = auth()->id();

        $todayAppointments = Appointment::where('doctor_id', $doctorId)
            ->whereDate('appointment_date', Carbon::today())
            ->count();

        $pendingAppointments = Appointment::where('doctor_id', $doctorId)
            ->where('status', 'pending')
            ->count();

        $completedAppointments = Appointment::where('doctor_id', $doctorId)
            ->where('status', 'completed')
            ->count();

        $weeklyAppointments = Appointment::where('doctor_id', $doctorId)
            ->whereBetween('appointment_date', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])
            ->count();

        $appointments = Appointment::with('patient')
            ->where('doctor_id', $doctorId)
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->get()
            ->map(function ($appointment) {
                return (object) [
                    'id' => $appointment->id,
                    'patient_id' => $appointment->patient_id,
                    'patient_name' => $appointment->patient->name,
                    'patient_phone' => $appointment->patient->phone,
                    'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
                    'appointment_time' => $appointment->appointment_time,
                    'appointment_type' => $appointment->appointment_type,
                    'status' => $appointment->status,
                    'notes' => $appointment->notes ?? 'No notes',
                    'symptoms' => $appointment->symptoms ?? 'No symptoms recorded'
                ];
            });

        $data = [
            'todayAppointments' => $todayAppointments,
            'pendingAppointments' => $pendingAppointments,
            'completedAppointments' => $completedAppointments,
            'weeklyAppointments' => $weeklyAppointments,
            'appointments' => $appointments
        ];

        return view('doctor.appointments', $data);
    }

    
    public function profile()
    {
        $user = auth()->user();

        // Get or create doctor profile, but use data from users table if available
        $doctor = Doctor::firstOrCreate(
            ['user_id' => $user->id],
            [
                'specialty' => $user->specialty ?? 'General Medicine',
                'experience' => $user->experience ?? 0,
                'phone' => $user->phone ?? '',
                'address' => $user->address ?? '',
                'bio' => $user->bio ?? '',
                'education' => '',
                'license_number' => '',
                'work_start' => '09:00',
                'work_end' => '17:00',
                'working_days' => 'Monday,Tuesday,Wednesday,Thursday,Friday'
            ]
        );

        // If doctor record exists but has default values, update with user data
        if ($doctor->specialty === 'General Medicine' && $user->specialty) {
            $doctor->update([
                'specialty' => $user->specialty,
                'experience' => $user->experience ?? $doctor->experience,
                'phone' => $user->phone ?? $doctor->phone,
                'address' => $user->address ?? $doctor->address,
                'bio' => $user->bio ?? $doctor->bio,
            ]);
        }

        
        $totalPatients = Appointment::where('doctor_id', $user->id)
            ->distinct('patient_id')
            ->count('patient_id');

        $monthlyAppointments = Appointment::where('doctor_id', $user->id)
            ->whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->count();

        $data = [
            'doctor' => $doctor,
            'stats' => [
                'total_patients' => $totalPatients,
                'monthly_appointments' => $monthlyAppointments,
            ]
        ];

        return view('doctor.profile', $data);
    }

    
    public function updateProfile(Request $request)
    {
        try {
            $user = auth()->user();

            
            $validated = $request->validate([
                'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
                'phone' => 'nullable|string|max:20',
                'license_number' => 'nullable|string|max:50',
                'address' => 'nullable|string|max:500',
                'bio' => 'nullable|string|max:1000',
                'education' => 'nullable|string|max:1000',
            ]);


            $user->update([
                'email' => $validated['email'],
            ]);


            $doctor = Doctor::firstOrCreate(
                ['user_id' => $user->id],
                []
            );


            $doctor->update([
                'phone' => $validated['phone'],
                'license_number' => $validated['license_number'],
                'address' => $validated['address'],
                'bio' => $validated['bio'],
                'education' => $validated['education'],
            ]);

            return redirect()->route('doctor.profile')->with('success', 'Profile updated successfully!');

        } catch (\Exception $e) {
            return redirect()->route('doctor.profile')->with('error', 'Failed to update profile. Please try again.');
        }
    }

    
    public function updateProfilePicture(Request $request)
    {
        try {
            $request->validate([
                'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', 
            ]);

            $user = auth()->user();

            
            if ($user->profile_picture && \Storage::disk('public')->exists($user->profile_picture)) {
                \Storage::disk('public')->delete($user->profile_picture);
            }

            
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');

            
            $user->update(['profile_picture' => $path]);

            return response()->json([
                'success' => true,
                'message' => 'Profile picture updated successfully!',
                'path' => asset('storage/' . $path)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile picture. Please try again.'
            ], 500);
        }
    }

    
    public function updateSchedule(Request $request)
    {
        try {
            $user = auth()->user();

            
            $validated = $request->validate([
                'work_start' => 'required|date_format:H:i',
                'work_end' => 'required|date_format:H:i|after:work_start',
                'working_days' => 'required|array|min:1',
                'working_days.*' => 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            ]);

            
            $doctor = Doctor::firstOrCreate(
                ['user_id' => $user->id],
                []
            );

            
            $doctor->update([
                'work_start' => $validated['work_start'],
                'work_end' => $validated['work_end'],
                'working_days' => implode(',', $validated['working_days']),
            ]);

            return redirect()->route('doctor.profile')->with('success', 'Schedule updated successfully!');

        } catch (\Exception $e) {
            return redirect()->route('doctor.profile')->with('error', 'Failed to update schedule. Please try again.');
        }
    }

    
    public function updatePrescription(Request $request, $id)
    {
        $prescription = Prescription::findOrFail($id);

        
        $request->validate([
            'medication' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'frequency' => 'required|string|max:255',
            'duration' => 'required|string|max:255',
            'instructions' => 'nullable|string|max:1000',
            'refills_remaining' => 'required|integer|min:0|max:10',
        ]);

        
        $prescription->update($request->only([
            'medication', 'dosage', 'frequency', 'duration',
            'instructions', 'refills_remaining'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Prescription updated successfully!',
            'prescription' => $prescription
        ]);
    }

    
    public function deletePrescription($id)
    {
        $prescription = Prescription::findOrFail($id);
        $prescription->delete();

        return response()->json([
            'success' => true,
            'message' => 'Prescription cancelled successfully!'
        ]);
    }

    
    public function confirmAppointment($id)
    {
        try {
            $appointment = Appointment::where('doctor_id', auth()->id())->findOrFail($id);

            if ($appointment->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only pending appointments can be confirmed.'
                ], 400);
            }

            $appointment->update(['status' => 'confirmed']);

            
            $appointment->load(['patient', 'doctor']);

            
            try {
                Mail::to($appointment->patient->email)->send(new AppointmentUpdated($appointment, 'confirmed'));
            } catch (\Exception $e) {
                \Log::error('Failed to send appointment confirmation email: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Appointment confirmed successfully! Patient has been notified via email.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while confirming the appointment: ' . $e->getMessage()
            ], 500);
        }
    }

    
    public function completeAppointment($id)
    {
        try {
            $appointment = Appointment::where('doctor_id', auth()->id())->findOrFail($id);

            if ($appointment->status !== 'confirmed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only confirmed appointments can be completed.'
                ], 400);
            }

            $appointment->update(['status' => 'completed']);

            
            $appointment->load(['patient', 'doctor']);

            
            try {
                Mail::to($appointment->patient->email)->send(new AppointmentUpdated($appointment, 'completed'));
            } catch (\Exception $e) {
                \Log::error('Failed to send appointment completion email: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Appointment completed successfully! Patient has been notified via email.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while completing the appointment: ' . $e->getMessage()
            ], 500);
        }
    }

    
    public function cancelAppointment($id)
    {
        try {
            $appointment = Appointment::where('doctor_id', auth()->id())->findOrFail($id);

            if (!in_array($appointment->status, ['pending', 'confirmed'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'This appointment cannot be cancelled.'
                ], 400);
            }

            $appointment->update(['status' => 'cancelled']);

            
            $appointment->load(['patient', 'doctor']);

            
            try {
                Mail::to($appointment->patient->email)->send(new AppointmentUpdated($appointment, 'cancelled'));
            } catch (\Exception $e) {
                \Log::error('Failed to send appointment cancellation email: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Appointment cancelled successfully! Patient has been notified via email.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while cancelling the appointment: ' . $e->getMessage()
            ], 500);
        }
    }

    
    public function storeAppointment(Request $request)
    {
        try {
            
            $request->validate([
                'patient_id' => 'required|exists:users,id',
                'appointment_date' => 'required|date|after_or_equal:today',
                'appointment_time' => 'required',
                'appointment_type' => 'required|string|max:255',
                'symptoms' => 'nullable|string|max:1000',
                'notes' => 'nullable|string|max:1000',
            ]);

            
            $appointment = Appointment::create([
                'patient_id' => $request->patient_id,
                'doctor_id' => auth()->id(),
                'appointment_date' => $request->appointment_date,
                'appointment_time' => $request->appointment_time,
                'appointment_type' => $request->appointment_type,
                'status' => 'confirmed', 
                'symptoms' => $request->symptoms,
                'notes' => $request->notes,
            ]);

            
            $appointment->load(['patient', 'doctor']);

            
            try {
                Mail::to($appointment->patient->email)->send(new AppointmentCreated($appointment));
            } catch (\Exception $e) {
                
                \Log::error('Failed to send appointment email: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Appointment scheduled successfully! Patient has been notified via email.',
                'appointment' => $appointment
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while scheduling the appointment: ' . $e->getMessage()
            ], 500);
        }
    }

    
    public function calendar()
    {
        return view('doctor.calendar');
    }

    
    public function prescriptions()
    {
        $doctorId = auth()->id();

        $totalPrescriptions = Prescription::where('doctor_id', $doctorId)->count();
        $activePrescriptions = Prescription::where('doctor_id', $doctorId)
            ->where('status', 'active')
            ->count();
        $thisMonthPrescriptions = Prescription::where('doctor_id', $doctorId)
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        $prescriptions = Prescription::with('patient')
            ->where('doctor_id', $doctorId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($prescription) {
                return (object) [
                    'id' => $prescription->id,
                    'patient_name' => $prescription->patient->name,
                    'patient_id' => 'P' . str_pad($prescription->patient->id, 3, '0', STR_PAD_LEFT),
                    'medication' => $prescription->medication,
                    'dosage' => $prescription->dosage,
                    'frequency' => $prescription->frequency,
                    'duration' => $prescription->duration,
                    'prescribed_date' => $prescription->prescribed_date->format('Y-m-d'),
                    'status' => $prescription->status,
                    'instructions' => $prescription->instructions,
                    'refills_remaining' => $prescription->refills_remaining
                ];
            });

        
        $patients = User::where('role', 'patient')
            ->orderBy('name')
            ->get()
            ->map(function ($patient) {
                return (object) [
                    'id' => $patient->id,
                    'name' => $patient->name,
                    'patient_id' => 'P' . str_pad($patient->id, 3, '0', STR_PAD_LEFT)
                ];
            });

        $data = [
            'totalPrescriptions' => $totalPrescriptions,
            'activePrescriptions' => $activePrescriptions,
            'thisMonthPrescriptions' => $thisMonthPrescriptions,
            'prescriptions' => $prescriptions,
            'patients' => $patients
        ];

        return view('doctor.prescriptions', $data);
    }

    
    public function storePrescription(Request $request)
    {
        
        $request->validate([
            'patient_id' => 'required|exists:users,id',
            'medication' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'frequency' => 'required|string|max:255',
            'duration' => 'required|string|max:255',
            'instructions' => 'nullable|string|max:1000',
            'refills' => 'required|integer|min:0|max:10'
        ]);

        
        $prescription = Prescription::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => auth()->id(),
            'medication' => $request->medication,
            'dosage' => $request->dosage,
            'frequency' => $request->frequency,
            'duration' => $request->duration,
            'instructions' => $request->instructions,
            'refills_remaining' => $request->refills,
            'status' => 'active',
            'prescribed_date' => now(),
            'price' => rand(10, 200) 
        ]);

        
        $prescription->load(['patient', 'doctor']);

        
        try {
            Mail::to($prescription->patient->email)->send(new PrescriptionCreated($prescription));
        } catch (\Exception $e) {
            \Log::error('Failed to send prescription email: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Prescription created successfully! Patient has been notified via email.',
            'prescription' => $prescription
        ]);
    }

    
    public function create()
    {
        
    }

    
    public function store(Request $request)
    {
        
    }

    
    public function show(Doctor $doctor)
    {
        
    }

    
    public function edit(Doctor $doctor)
    {
        
    }

    
    public function update(Request $request, Doctor $doctor)
    {
        
    }

    
    public function destroy(Doctor $doctor)
    {
        
    }
}
