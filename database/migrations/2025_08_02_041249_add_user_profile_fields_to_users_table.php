<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('age')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('phone')->nullable();
            $table->string('specialty')->nullable(); // For doctors
            $table->integer('experience')->nullable(); // For doctors
            $table->text('address')->nullable();
            $table->text('bio')->nullable();
            $table->string('blood_type')->nullable(); // For patients
            $table->integer('height')->nullable(); // For patients (in cm)
            $table->integer('weight')->nullable(); // For patients (in kg)
            $table->string('emergency_contact_name')->nullable(); // For patients
            $table->string('emergency_contact_phone')->nullable(); // For patients
            $table->text('allergies')->nullable(); // For patients
            $table->text('medical_conditions')->nullable(); // For patients
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'age', 'gender', 'phone', 'specialty', 'experience', 'address', 'bio',
                'blood_type', 'height', 'weight', 'emergency_contact_name',
                'emergency_contact_phone', 'allergies', 'medical_conditions'
            ]);
        });
    }
};
