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
        Schema::create('good_receipts', function (Blueprint $table) {

            $table->id();

            // Header GR
            $table->string('gr_number')->unique();

            // Date
            $table->date('production_date')->nullable();
            $table->date('delivery_date')->nullable();
            $table->date('posting_date')->nullable();

            // Vehicle
            $table->string('vehicle_code')->nullable();
            $table->string('license_plate')->nullable();
            $table->string('driver_name')->nullable();

            // Warehouse
            $table->string('warehouse')->nullable();

            // Document
            $table->string('material_document')->nullable();

            // Logistic
            $table->string('logistic_pic')->nullable();

            // Temperature
            $table->decimal('temperature_1', 5, 2)->nullable();
            $table->decimal('temperature_2', 5, 2)->nullable();
            $table->decimal('temperature_3', 5, 2)->nullable();

            // Notes
            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('good_receipts');
    }
};