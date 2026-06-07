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
        Schema::create('document_orders', function (Blueprint $table) {
           $table->id();
            
            $table->date('production_date')->nullable();
            // gr_order dibuat string agar bisa input manual (bisa kombinasi huruf/angka) dan unique
            $table->string('order')->unique(); 
            // Material
            $table->string('material')->nullable();
            
            $table->string('product')->nullable();
            
            // Kolom batch diganti menjadi in_coming
            $table->string('in_coming')->nullable(); 
            
            $table->decimal('total_qty', 12, 2)->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_orders');
    }
};