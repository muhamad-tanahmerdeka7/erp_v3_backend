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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id')->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->foreignId('role_id')->constrained('roles')->onDelete('restrict');
            $table->string('department');
            $table->string('position');
            $table->string('phone')->nullable();
            $table->string('avatar')->nullable();
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        // Insert default admin user
        DB::table('users')->insert([
            'employee_id' => 'ADMIN001',
            'name' => 'Administrator',
            'email' => 'admin@erp.com',
            'password' => Hash::make('password'),
            'role_id' => 1,
            'department' => 'IT',
            'position' => 'System Admin',
            'is_active' => true,
            'created_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};