<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;

class AppointmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = User::where('role', 'doctor')->get();
        $patients = User::where('role', 'patient')->get();

        if ($doctors->isEmpty() || $patients->isEmpty()) {
            return;
        }

        $appointmentTypes = ['Consultation', 'Follow-up', 'Check-up', 'Emergency', 'Routine Visit'];
        $statuses = ['pending', 'confirmed', 'completed', 'cancelled'];
        $locations = ['Room 101', 'Room 102', 'Room 201', 'Room 202', 'Room 301'];

        // Create appointments for the past month
        for ($i = 0; $i < 50; $i++) {
            $doctor = $doctors->random();
            $patient = $patients->random();

            // Random date within the last 30 days or next 30 days
            $date = Carbon::now()->addDays(rand(-30, 30));

            // Random time during business hours (9 AM to 5 PM)
            $hour = rand(9, 16);
            $minute = rand(0, 1) * 30; // 0 or 30 minutes
            $time = sprintf('%02d:%02d', $hour, $minute);

            Appointment::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'appointment_date' => $date->format('Y-m-d'),
                'appointment_time' => $time,
                'appointment_type' => $appointmentTypes[array_rand($appointmentTypes)],
                'status' => $date->isPast() ?
                    (rand(1, 10) > 2 ? 'completed' : 'cancelled') :
                    $statuses[array_rand(['pending', 'confirmed'])],
                'notes' => $this->getRandomNotes(),
                'symptoms' => $this->getRandomSymptoms(),
                'location' => $locations[array_rand($locations)],
            ]);
        }
    }

    private function getRandomNotes(): string
    {
        $notes = [
            'Regular checkup appointment',
            'Follow-up for previous treatment',
            'Patient requested consultation',
            'Routine health screening',
            'Medication review needed',
            'Blood pressure monitoring',
            'Diabetes management consultation',
            'Annual physical examination',
            'Specialist referral follow-up',
            'Preventive care visit',
        ];

        return $notes[array_rand($notes)];
    }

    private function getRandomSymptoms(): string
    {
        $symptoms = [
            'Headache, fatigue',
            'Chest pain, shortness of breath',
            'Fever, cough',
            'Back pain, muscle stiffness',
            'Nausea, dizziness',
            'Joint pain, swelling',
            'Skin rash, itching',
            'Stomach pain, indigestion',
            'Sleep problems, anxiety',
            'No specific symptoms - routine visit',
        ];

        return $symptoms[array_rand($symptoms)];
    }
}
