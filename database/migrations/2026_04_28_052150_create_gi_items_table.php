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
         Schema::create('gi_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goods_issue_id')->constrained('goods_issues')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products');
            $table->string('batch_no');
            $table->string('storage_location');
            $table->decimal('quantity', 15, 2);
            $table->decimal('issued_quantity', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gi_items');
    }
};