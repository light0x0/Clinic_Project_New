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
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('generic_name')->nullable();
            $table->string('brand_name')->nullable();
            $table->string('category')->nullable();
            $table->text('description')->nullable();
            $table->string('dosage_form'); // tablet, capsule, syrup, injection, etc.
            $table->string('strength'); // 500mg, 10ml, etc.
            $table->decimal('unit_price', 10, 2);
            $table->integer('stock_quantity')->default(0);
            $table->integer('minimum_stock_level')->default(10);
            $table->string('supplier')->nullable();
            $table->string('batch_number')->nullable();
            $table->date('manufacturing_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('storage_conditions')->nullable();
            $table->boolean('prescription_required')->default(true);
            $table->enum('status', ['active', 'inactive', 'discontinued'])->default('active');
            $table->text('side_effects')->nullable();
            $table->text('contraindications')->nullable();
            $table->text('usage_instructions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
