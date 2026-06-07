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
        Schema::create('good_issue_items', function (Blueprint $table) {
            $table->id();
        // Relasi ke tabel good_issues
        $table->foreignId('good_issue_id')->constrained('good_issues')->onDelete('cascade');
        $table->string('material_name');
        $table->string('batch')->nullable();
        $table->string('location')->nullable();
        $table->decimal('qty', 15, 2);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('good_issue_items');
    }
};