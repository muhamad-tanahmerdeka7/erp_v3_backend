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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('category');
            $table->string('unit')->default('PCS');
            $table->decimal('weight', 10, 2)->nullable();
            $table->text('specifications')->nullable();
            $table->string('image_url')->nullable();
            $table->decimal('min_stock', 15, 2)->default(0);
            $table->decimal('max_stock', 15, 2)->default(0);
            $table->decimal('reorder_point', 15, 2)->default(0);
            $table->decimal('average_cost', 15, 2)->default(0);
            $table->timestamps();
        });

        $products = [
            ['code' => 'PRD001', 'name' => 'Raw Material A', 'category' => 'Raw Material', 'unit' => 'KG', 'min_stock' => 100, 'max_stock' => 1000],
            ['code' => 'PRD002', 'name' => 'Raw Material B', 'category' => 'Raw Material', 'unit' => 'KG', 'min_stock' => 50, 'max_stock' => 500],
            ['code' => 'PRD003', 'name' => 'Packaging Box', 'category' => 'Packaging', 'unit' => 'PCS', 'min_stock' => 500, 'max_stock' => 5000],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert(array_merge($product, ['created_at' => now()]));
        }
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
};