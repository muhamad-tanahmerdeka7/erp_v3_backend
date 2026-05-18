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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('contact_person');
            $table->string('phone');
            $table->string('email');
            $table->text('address');
            $table->string('tax_number')->nullable();
            $table->string('payment_terms')->default('Net 30');
            $table->decimal('credit_limit', 15, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::table('suppliers')->insert([
            'code' => 'SUP001',
            'name' => 'PT. Supplier Utama',
            'contact_person' => 'Budi Santoso',
            'phone' => '08123456789',
            'email' => 'info@supplierutama.com',
            'address' => 'Jakarta, Indonesia',
            'is_active' => true,
            'created_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('suppliers');
    }
};