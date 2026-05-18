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
       Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('batch_no');
            $table->string('storage_location');
            $table->string('rack_position')->nullable();
            $table->decimal('quantity', 15, 2)->default(0);
            $table->decimal('reserved_quantity', 15, 2)->default(0);
            $table->decimal('blocked_quantity', 15, 2)->default(0);
            $table->date('production_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('status')->default('Available');
            $table->timestamps();
            
            $table->unique(['product_id', 'batch_no', 'storage_location']);
            $table->index(['status', 'expiry_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('stocks');
    }
};