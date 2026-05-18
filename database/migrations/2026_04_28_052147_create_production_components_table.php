<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('production_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_order_id')->constrained('production_orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products');
            $table->decimal('required_quantity', 15, 2);
            $table->decimal('issued_quantity', 15, 2)->default(0);
            $table->timestamps();
            
            // Index untuk mempercepat query
            $table->index(['production_order_id', 'product_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('production_components');
    }
};