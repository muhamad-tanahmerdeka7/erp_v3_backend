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
    {  Schema::table('good_receipts', function (Blueprint $table) {
        // Tambahkan kolom setelah 'gr_number' (opsional)
        $table->string('order_reference')->nullable()->after('gr_number');
    });
}

public function down(): void
{
    Schema::table('good_receipts', function (Blueprint $table) {
        $table->dropColumn('order_reference');
    });
}
};