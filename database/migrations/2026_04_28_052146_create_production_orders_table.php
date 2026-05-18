<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('production_orders', function (Blueprint $table) {
            $table->id();
            $table->string('production_order_number')->unique();
            $table->string('product_code');
            $table->string('product_name');
            $table->decimal('planned_quantity', 15, 2);
            $table->decimal('produced_quantity', 15, 2)->default(0);
            $table->decimal('defect_quantity', 15, 2)->default(0);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('status')->default('Planned');
            // Planned, In Progress, QC Pending, Completed, Cancelled
            $table->foreignId('created_by')->constrained('users');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Index untuk mempercepat query
            $table->index('status');
            $table->index('start_date');
            $table->index('production_order_number');
        });
    }

    public function down()
    {
        Schema::dropIfExists('production_orders');
    }
};