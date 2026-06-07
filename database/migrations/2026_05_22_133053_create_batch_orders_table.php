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
        Schema::create('batch_orders', function (Blueprint $table) {
           $table->id();
            $table->string('order_number')->unique(); 
            $table->string('material'); 
            $table->string('plant')->default('B001'); 
            
            // --- UBAH DI SINI: description menjadi product ---
            $table->string('product'); 
            
            $table->decimal('quantity', 10, 3); 
            $table->string('uom', 10); 
            $table->date('date_production'); 
            $table->string('status')->default('Pending'); 
            
            // Kolom nullable untuk proses batch
            $table->string('batch_number')->nullable(); 
            $table->date('expired_date')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_orders');
    }
};