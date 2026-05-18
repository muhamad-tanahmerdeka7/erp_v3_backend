<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  
        public function up()
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('display_name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insert default roles
        DB::table('roles')->insert([
            ['id' => 1, 'name' => 'admin', 'display_name' => 'Administrator', 'created_at' => now()],
            ['id' => 2, 'name' => 'production_staff', 'display_name' => 'Staff Production', 'created_at' => now()],
            ['id' => 3, 'name' => 'qc', 'display_name' => 'Quality Control', 'created_at' => now()],
            ['id' => 4, 'name' => 'logistik', 'display_name' => 'Logistik', 'created_at' => now()],
            ['id' => 5, 'name' => 'manager', 'display_name' => 'Manager', 'created_at' => now()],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('roles');
    }
};