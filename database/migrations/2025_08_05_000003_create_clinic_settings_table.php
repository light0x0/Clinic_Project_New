<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clinic_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string'); // string, boolean, integer, decimal, json
            $table->text('description')->nullable();
            $table->string('group')->default('general'); // general, payment, stripe, schedule, etc.
            $table->timestamps();
        });

        // Insert default settings
        DB::table('clinic_settings')->insert([
            [
                'key' => 'clinic_name',
                'value' => 'ClinicPro Medical Center',
                'type' => 'string',
                'description' => 'Name of the clinic',
                'group' => 'general',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'clinic_address',
                'value' => '123 Medical Street, Health City, HC 12345',
                'type' => 'string',
                'description' => 'Clinic address',
                'group' => 'general',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'clinic_phone',
                'value' => '+1 (555) 123-4567',
                'type' => 'string',
                'description' => 'Clinic phone number',
                'group' => 'general',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'clinic_email',
                'value' => 'info@clinicpro.com',
                'type' => 'string',
                'description' => 'Clinic email address',
                'group' => 'general',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'appointment_fee',
                'value' => '50.00',
                'type' => 'decimal',
                'description' => 'Default appointment fee',
                'group' => 'payment',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'consultation_fee',
                'value' => '75.00',
                'type' => 'decimal',
                'description' => 'Default consultation fee',
                'group' => 'payment',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'stripe_publishable_key',
                'value' => '',
                'type' => 'string',
                'description' => 'Stripe publishable key',
                'group' => 'stripe',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'stripe_secret_key',
                'value' => '',
                'type' => 'string',
                'description' => 'Stripe secret key',
                'group' => 'stripe',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'stripe_webhook_secret',
                'value' => '',
                'type' => 'string',
                'description' => 'Stripe webhook secret',
                'group' => 'stripe',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'working_hours',
                'value' => '{"monday":{"open":"09:00","close":"17:00","closed":false},"tuesday":{"open":"09:00","close":"17:00","closed":false},"wednesday":{"open":"09:00","close":"17:00","closed":false},"thursday":{"open":"09:00","close":"17:00","closed":false},"friday":{"open":"09:00","close":"17:00","closed":false},"saturday":{"open":"09:00","close":"13:00","closed":false},"sunday":{"open":"","close":"","closed":true}}',
                'type' => 'json',
                'description' => 'Clinic working hours',
                'group' => 'schedule',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'appointment_duration',
                'value' => '30',
                'type' => 'integer',
                'description' => 'Default appointment duration in minutes',
                'group' => 'schedule',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'advance_booking_days',
                'value' => '30',
                'type' => 'integer',
                'description' => 'How many days in advance patients can book appointments',
                'group' => 'schedule',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinic_settings');
    }
};
