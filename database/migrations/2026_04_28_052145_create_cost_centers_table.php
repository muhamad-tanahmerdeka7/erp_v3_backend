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
       Schema::create('cost_centers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('type');
            $table->string('manager');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::table('cost_centers')->insert([
            ['code' => 'CC001', 'name' => 'Production Department', 'type' => 'Production', 'manager' => 'John Doe', 'is_active' => true, 'created_at' => now()],
            ['code' => 'CC002', 'name' => 'Warehouse', 'type' => 'Logistics', 'manager' => 'Jane Smith', 'is_active' => true, 'created_at' => now()],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('cost_centers');
    }
};