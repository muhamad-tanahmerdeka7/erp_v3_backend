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
        Schema::create('gr_items', function (Blueprint $table) {

            $table->id();

            // Relasi ke header GR
            $table->foreignId('good_receipt_id')
                  ->constrained('good_receipts')
                  ->cascadeOnDelete();

            // Product
            $table->string('product')->nullable();
            $table->string('material_name')->nullable();

            // Quantity
            $table->decimal('qty', 12, 2)->default(0);

            // Storage
            $table->string('location')->nullable();
            $table->string('batch')->nullable();

            // Temperature per item
            $table->decimal('temperature', 5, 2)->nullable();

            // Expired Date
            $table->date('expired_date')->nullable();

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
        Schema::dropIfExists('gr_items');
    }
};