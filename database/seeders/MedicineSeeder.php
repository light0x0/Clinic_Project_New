<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Medicine;
use Carbon\Carbon;

class MedicineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $medicines = [
            [
                'name' => 'Paracetamol 500mg',
                'generic_name' => 'Paracetamol',
                'brand_name' => 'Tylenol',
                'category' => 'Pain Relief',
                'description' => 'Pain reliever and fever reducer',
                'dosage_form' => 'Tablet',
                'strength' => '500mg',
                'unit_price' => 0.25,
                'stock_quantity' => 500,
                'minimum_stock_level' => 50,
                'supplier' => 'PharmaCorp Ltd',
                'batch_number' => 'PC2024001',
                'manufacturing_date' => Carbon::now()->subMonths(6),
                'expiry_date' => Carbon::now()->addYears(2),
                'storage_conditions' => 'Store in cool, dry place',
                'prescription_required' => false,
                'status' => 'active',
                'side_effects' => 'Rare: skin rash, nausea',
                'contraindications' => 'Liver disease, alcohol dependency',
                'usage_instructions' => 'Take 1-2 tablets every 4-6 hours as needed'
            ],
            [
                'name' => 'Amoxicillin 250mg',
                'generic_name' => 'Amoxicillin',
                'brand_name' => 'Amoxil',
                'category' => 'Antibiotics',
                'description' => 'Broad-spectrum antibiotic',
                'dosage_form' => 'Capsule',
                'strength' => '250mg',
                'unit_price' => 1.50,
                'stock_quantity' => 200,
                'minimum_stock_level' => 30,
                'supplier' => 'MediSupply Inc',
                'batch_number' => 'MS2024002',
                'manufacturing_date' => Carbon::now()->subMonths(4),
                'expiry_date' => Carbon::now()->addYears(3),
                'storage_conditions' => 'Store below 25°C',
                'prescription_required' => true,
                'status' => 'active',
                'side_effects' => 'Diarrhea, nausea, skin rash',
                'contraindications' => 'Penicillin allergy',
                'usage_instructions' => 'Take as prescribed by physician'
            ],
            [
                'name' => 'Lisinopril 10mg',
                'generic_name' => 'Lisinopril',
                'brand_name' => 'Prinivil',
                'category' => 'Cardiovascular',
                'description' => 'ACE inhibitor for blood pressure',
                'dosage_form' => 'Tablet',
                'strength' => '10mg',
                'unit_price' => 2.00,
                'stock_quantity' => 150,
                'minimum_stock_level' => 25,
                'supplier' => 'CardioMed Solutions',
                'batch_number' => 'CM2024003',
                'manufacturing_date' => Carbon::now()->subMonths(3),
                'expiry_date' => Carbon::now()->addYears(2),
                'storage_conditions' => 'Store at room temperature',
                'prescription_required' => true,
                'status' => 'active',
                'side_effects' => 'Dry cough, dizziness, hyperkalemia',
                'contraindications' => 'Pregnancy, angioedema history',
                'usage_instructions' => 'Take once daily as prescribed'
            ],
            [
                'name' => 'Metformin 500mg',
                'generic_name' => 'Metformin',
                'brand_name' => 'Glucophage',
                'category' => 'Diabetes',
                'description' => 'Diabetes medication',
                'dosage_form' => 'Tablet',
                'strength' => '500mg',
                'unit_price' => 0.75,
                'stock_quantity' => 300,
                'minimum_stock_level' => 40,
                'supplier' => 'DiabetCare Pharma',
                'batch_number' => 'DC2024004',
                'manufacturing_date' => Carbon::now()->subMonths(5),
                'expiry_date' => Carbon::now()->addYears(3),
                'storage_conditions' => 'Store in original container',
                'prescription_required' => true,
                'status' => 'active',
                'side_effects' => 'Nausea, diarrhea, metallic taste',
                'contraindications' => 'Kidney disease, liver disease',
                'usage_instructions' => 'Take with meals as prescribed'
            ],
            [
                'name' => 'Ibuprofen 400mg',
                'generic_name' => 'Ibuprofen',
                'brand_name' => 'Advil',
                'category' => 'Pain Relief',
                'description' => 'Anti-inflammatory pain reliever',
                'dosage_form' => 'Tablet',
                'strength' => '400mg',
                'unit_price' => 0.35,
                'stock_quantity' => 8, // Low stock for testing
                'minimum_stock_level' => 50,
                'supplier' => 'PainRelief Corp',
                'batch_number' => 'PR2024005',
                'manufacturing_date' => Carbon::now()->subMonths(8),
                'expiry_date' => Carbon::now()->addDays(20), // Near expiry for testing
                'storage_conditions' => 'Store in cool, dry place',
                'prescription_required' => false,
                'status' => 'active',
                'side_effects' => 'Stomach upset, dizziness',
                'contraindications' => 'Stomach ulcers, kidney problems',
                'usage_instructions' => 'Take with food, maximum 3 times daily'
            ],
            [
                'name' => 'Omeprazole 20mg',
                'generic_name' => 'Omeprazole',
                'brand_name' => 'Prilosec',
                'category' => 'Gastrointestinal',
                'description' => 'Proton pump inhibitor',
                'dosage_form' => 'Capsule',
                'strength' => '20mg',
                'unit_price' => 1.25,
                'stock_quantity' => 100,
                'minimum_stock_level' => 20,
                'supplier' => 'GastroMed Inc',
                'batch_number' => 'GM2024006',
                'manufacturing_date' => Carbon::now()->subMonths(2),
                'expiry_date' => Carbon::now()->addYears(2),
                'storage_conditions' => 'Store at room temperature',
                'prescription_required' => true,
                'status' => 'active',
                'side_effects' => 'Headache, nausea, diarrhea',
                'contraindications' => 'Liver disease',
                'usage_instructions' => 'Take before meals as prescribed'
            ],
            [
                'name' => 'Aspirin 75mg',
                'generic_name' => 'Acetylsalicylic Acid',
                'brand_name' => 'Bayer',
                'category' => 'Cardiovascular',
                'description' => 'Low-dose aspirin for heart protection',
                'dosage_form' => 'Tablet',
                'strength' => '75mg',
                'unit_price' => 0.15,
                'stock_quantity' => 0, // Out of stock for testing
                'minimum_stock_level' => 100,
                'supplier' => 'HeartCare Pharma',
                'batch_number' => 'HC2024007',
                'manufacturing_date' => Carbon::now()->subMonths(10),
                'expiry_date' => Carbon::now()->subDays(30), // Expired for testing
                'storage_conditions' => 'Store in dry place',
                'prescription_required' => false,
                'status' => 'active',
                'side_effects' => 'Stomach irritation, bleeding risk',
                'contraindications' => 'Bleeding disorders, stomach ulcers',
                'usage_instructions' => 'Take once daily with food'
            ],
            [
                'name' => 'Vitamin D3 1000IU',
                'generic_name' => 'Cholecalciferol',
                'brand_name' => 'VitaD',
                'category' => 'Vitamins & Supplements',
                'description' => 'Vitamin D supplement',
                'dosage_form' => 'Tablet',
                'strength' => '1000IU',
                'unit_price' => 0.50,
                'stock_quantity' => 250,
                'minimum_stock_level' => 30,
                'supplier' => 'VitaSupply Ltd',
                'batch_number' => 'VS2024008',
                'manufacturing_date' => Carbon::now()->subMonths(1),
                'expiry_date' => Carbon::now()->addYears(3),
                'storage_conditions' => 'Store in cool, dry place',
                'prescription_required' => false,
                'status' => 'active',
                'side_effects' => 'Rare: nausea, constipation',
                'contraindications' => 'Hypercalcemia',
                'usage_instructions' => 'Take one tablet daily'
            ]
        ];

        foreach ($medicines as $medicine) {
            Medicine::create($medicine);
        }
    }
}
