<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Prescription;
use App\Models\User;
use Carbon\Carbon;

class PrescriptionSeeder extends Seeder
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

        $medications = [
            ['name' => 'Lisinopril 10mg', 'price' => 22.99],
            ['name' => 'Metformin 500mg', 'price' => 18.99],
            ['name' => 'Amoxicillin 250mg', 'price' => 28.99],
            ['name' => 'Ibuprofen 400mg', 'price' => 15.99],
            ['name' => 'Paracetamol 500mg', 'price' => 12.99],
            ['name' => 'Omeprazole 20mg', 'price' => 24.99],
            ['name' => 'Vitamin D3 1000IU', 'price' => 16.99],
            ['name' => 'Aspirin 75mg', 'price' => 9.99],
            ['name' => 'Cetirizine 10mg', 'price' => 13.99],
            ['name' => 'Simvastatin 20mg', 'price' => 19.99],
        ];

        $dosages = [
            'Once daily',
            'Twice daily',
            'Three times daily',
            'Once daily with food',
            'Twice daily with meals',
            'As needed',
            'Every 8 hours',
            'Every 12 hours',
        ];

        $frequencies = [
            'Once daily',
            'Twice daily',
            'Three times daily',
            'Four times daily',
            'As needed',
            'Every 8 hours',
        ];

        $durations = [
            '7 days',
            '10 days',
            '14 days',
            '30 days',
            '3 months',
            '6 months',
            '1 year',
        ];

        // Create prescriptions
        for ($i = 0; $i < 30; $i++) {
            $doctor = $doctors->random();
            $patient = $patients->random();
            $medication = $medications[array_rand($medications)];

            $prescribedDate = Carbon::now()->subDays(rand(1, 90));
            $duration = $durations[array_rand($durations)];

            // Calculate end date based on duration
            $endDate = $this->calculateEndDate($prescribedDate, $duration);

            Prescription::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'medication' => $medication['name'],
                'dosage' => $dosages[array_rand($dosages)],
                'frequency' => $frequencies[array_rand($frequencies)],
                'duration' => $duration,
                'instructions' => $this->getRandomInstructions(),
                'refills_remaining' => rand(0, 5),
                'price' => $medication['price'],
                'status' => $endDate->isPast() ? 'completed' : 'active',
                'prescribed_date' => $prescribedDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
            ]);
        }
    }

    private function calculateEndDate(Carbon $startDate, string $duration): Carbon
    {
        $endDate = $startDate->copy();

        if (str_contains($duration, 'days')) {
            $days = (int) filter_var($duration, FILTER_SANITIZE_NUMBER_INT);
            $endDate->addDays($days);
        } elseif (str_contains($duration, 'months')) {
            $months = (int) filter_var($duration, FILTER_SANITIZE_NUMBER_INT);
            $endDate->addMonths($months);
        } elseif (str_contains($duration, 'year')) {
            $years = (int) filter_var($duration, FILTER_SANITIZE_NUMBER_INT);
            $endDate->addYears($years ?: 1);
        }

        return $endDate;
    }

    private function getRandomInstructions(): string
    {
        $instructions = [
            'Take with food to reduce stomach irritation',
            'Take on an empty stomach for better absorption',
            'Take with plenty of water',
            'Take at bedtime',
            'Take in the morning',
            'Complete the full course even if feeling better',
            'Monitor blood pressure regularly',
            'Monitor blood sugar levels',
            'Avoid alcohol while taking this medication',
            'Take with breakfast and dinner',
        ];

        return $instructions[array_rand($instructions)];
    }
}
