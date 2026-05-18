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
            $table->foreignId('goods_receipt_id')->constrained('goods_receipts')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products');
            $table->foreignId('po_item_id')->nullable()->constrained('po_items');
            $table->decimal('quantity', 15, 2);
            $table->decimal('accepted_quantity', 15, 2)->nullable();
            $table->decimal('rejected_quantity', 15, 2)->default(0);
            $table->string('batch_no');
            $table->string('storage_location');
            $table->string('rack_position')->nullable();
            $table->date('production_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('qc_status')->default('Pending');
            $table->text('qc_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gr_items');
    }
};