<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CalendarController extends Controller
{
    
    public function getEvents(Request $request)
    {
        $user = auth()->user();
        $start = $request->get('start');
        $end = $request->get('end');

        
        Log::info('Calendar Events Request', [
            'user_id' => $user->id,
            'user_role' => $user->role,
            'start' => $start,
            'end' => $end
        ]);

        $events = [];

        switch ($user->role) {
            case 'admin':
                $events = $this->getAdminEvents($start, $end);
                break;
            case 'doctor':
                $events = $this->getDoctorEvents($user->id, $start, $end);
                break;
            case 'patient':
                $events = $this->getPatientEvents($user->id, $start, $end);
                break;
        }

        Log::info('Calendar Events Response', ['events_count' => count($events)]);

        return response()->json($events);
    }

    
    private function getAdminEvents($start, $end)
    {
        $events = [];

        
        $appointments = Appointment::with(['patient', 'doctor'])
            ->whereBetween('appointment_date', [$start, $end])
            ->get();

        foreach ($appointments as $appointment) {
            $events[] = [
                'id' => 'appointment_' . $appointment->id,
                'title' => $appointment->doctor->name . ' - ' . $appointment->patient->name,
                'start' => $appointment->appointment_date . 'T' . $appointment->appointment_time,
                'end' => Carbon::parse($appointment->appointment_date . ' ' . $appointment->appointment_time)
                    ->addMinutes(30)->format('Y-m-d\TH:i:s'),
                'backgroundColor' => $this->getStatusColor($appointment->status),
                'borderColor' => $this->getStatusColor($appointment->status, true),
                'extendedProps' => [
                    'type' => 'appointment',
                    'doctor' => $appointment->doctor->name,
                    'patient' => $appointment->patient->name,
                    'patient_email' => $appointment->patient->email,
                    'patient_phone' => $appointment->patient->phone ?? 'N/A',
                    'status' => $appointment->status,
                    'reason' => $appointment->appointment_type,
                    'notes' => $appointment->notes,
                    'symptoms' => $appointment->symptoms,
                    'created_at' => $appointment->created_at->format('Y-m-d H:i:s')
                ]
            ];
        }

        
        $prescriptions = Prescription::with(['patient', 'doctor'])
            ->whereBetween('prescribed_date', [$start, $end])
            ->get();

        foreach ($prescriptions as $prescription) {
            $events[] = [
                'id' => 'prescription_' . $prescription->id,
                'title' => '💊 ' . $prescription->medication . ' - ' . $prescription->patient->name,
                'start' => $prescription->prescribed_date,
                'backgroundColor' => '#10B981',
                'borderColor' => '#059669',
                'extendedProps' => [
                    'type' => 'prescription',
                    'doctor' => $prescription->doctor->name,
                    'patient' => $prescription->patient->name,
                    'medication' => $prescription->medication,
                    'dosage' => $prescription->dosage,
                    'frequency' => $prescription->frequency,
                    'duration' => $prescription->duration,
                    'status' => $prescription->status,
                    'refills_remaining' => $prescription->refills_remaining,
                    'price' => '$' . number_format($prescription->price, 2),
                    'instructions' => $prescription->instructions
                ]
            ];
        }

        return $events;
    }

    
    private function getDoctorEvents($doctorId, $start, $end)
    {
        $events = [];

        
        $appointments = Appointment::with(['patient'])
            ->where('doctor_id', $doctorId)
            ->whereBetween('appointment_date', [$start, $end])
            ->get();

        Log::info('Doctor Appointments Query', [
            'doctor_id' => $doctorId,
            'start' => $start,
            'end' => $end,
            'appointments_found' => $appointments->count()
        ]);

        foreach ($appointments as $appointment) {
            
            $appointmentDateTime = Carbon::parse($appointment->appointment_date)->format('Y-m-d') . 'T' .
                                 Carbon::parse($appointment->appointment_time)->format('H:i:s');

            $events[] = [
                'id' => 'appointment_' . $appointment->id,
                'title' => $appointment->patient->name . ' - ' . ($appointment->appointment_type ?? 'Consultation'),
                'start' => $appointmentDateTime,
                'end' => Carbon::parse($appointmentDateTime)->addMinutes(30)->format('Y-m-d\TH:i:s'),
                'backgroundColor' => $this->getStatusColor($appointment->status),
                'borderColor' => $this->getStatusColor($appointment->status, true),
                'extendedProps' => [
                    'type' => 'appointment',
                    'patient' => $appointment->patient->name,
                    'patient_email' => $appointment->patient->email,
                    'patient_phone' => $appointment->patient->phone ?? 'N/A',
                    'patient_age' => $appointment->patient->date_of_birth ?
                        Carbon::parse($appointment->patient->date_of_birth)->age : 'N/A',
                    'status' => $appointment->status,
                    'reason' => $appointment->appointment_type ?? 'Consultation',
                    'notes' => $appointment->notes,
                    'symptoms' => $appointment->symptoms,
                    'location' => $appointment->location ?? 'Main Office',
                    'created_at' => $appointment->created_at->format('Y-m-d H:i:s')
                ]
            ];
        }

        Log::info('Doctor Events Generated', ['events_count' => count($events)]);

        return $events;
    }

    
    private function getPatientEvents($patientId, $start, $end)
    {
        $events = [];

        
        $appointments = Appointment::with(['doctor'])
            ->where('patient_id', $patientId)
            ->whereBetween('appointment_date', [$start, $end])
            ->get();

        Log::info('Patient Appointments Query', [
            'patient_id' => $patientId,
            'start' => $start,
            'end' => $end,
            'appointments_found' => $appointments->count()
        ]);

        foreach ($appointments as $appointment) {
            
            $appointmentDateTime = Carbon::parse($appointment->appointment_date)->format('Y-m-d') . 'T' .
                                 Carbon::parse($appointment->appointment_time)->format('H:i:s');

            $events[] = [
                'id' => 'appointment_' . $appointment->id,
                'title' => 'Dr. ' . $appointment->doctor->name . ' - ' . $appointment->appointment_type,
                'start' => $appointmentDateTime,
                'end' => Carbon::parse($appointmentDateTime)->addMinutes(30)->format('Y-m-d\TH:i:s'),
                'backgroundColor' => $this->getStatusColor($appointment->status),
                'borderColor' => $this->getStatusColor($appointment->status, true),
                'extendedProps' => [
                    'type' => 'appointment',
                    'doctor' => $appointment->doctor->name,
                    'doctor_specialization' => $appointment->doctor->specialization ?? 'General Practice',
                    'status' => $appointment->status,
                    'reason' => $appointment->appointment_type,
                    'notes' => $appointment->notes,
                    'symptoms' => $appointment->symptoms,
                    'location' => 'Clinic Room ' . ($appointment->id % 5 + 1),
                    'created_at' => $appointment->created_at->format('Y-m-d H:i:s')
                ]
            ];
        }

        
        $prescriptions = Prescription::with(['doctor'])
            ->where('patient_id', $patientId)
            ->whereBetween('prescribed_date', [$start, $end])
            ->get();

        foreach ($prescriptions as $prescription) {
            $events[] = [
                'id' => 'prescription_' . $prescription->id,
                'title' => '💊 ' . $prescription->medication . ' prescribed',
                'start' => $prescription->prescribed_date,
                'backgroundColor' => '#10B981',
                'borderColor' => '#059669',
                'extendedProps' => [
                    'type' => 'prescription',
                    'doctor' => $prescription->doctor->name,
                    'medication' => $prescription->medication,
                    'dosage' => $prescription->dosage,
                    'frequency' => $prescription->frequency,
                    'duration' => $prescription->duration,
                    'status' => $prescription->status,
                    'refills_remaining' => $prescription->refills_remaining,
                    'price' => '$' . number_format($prescription->price, 2),
                    'instructions' => $prescription->instructions
                ]
            ];
        }

        return $events;
    }

    
    private function getStatusColor($status, $border = false)
    {
        $colors = [
            'pending' => $border ? '#F59E0B' : '#FCD34D',
            'confirmed' => $border ? '#059669' : '#10B981',
            'completed' => $border ? '#2563EB' : '#3B82F6',
            'cancelled' => $border ? '#DC2626' : '#EF4444',
            'rescheduled' => $border ? '#7C3AED' : '#8B5CF6'
        ];

        return $colors[$status] ?? ($border ? '#6B7280' : '#9CA3AF');
    }
}
