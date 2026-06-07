<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatchOrder extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'batch_orders';

    // Kolom yang diizinkan untuk diisi secara massal
    // Saya telah menyesuaikan nama kolom agar sesuai dengan data dari Purchase Order
    protected $fillable = [
        'order_number',    // Untuk field: Order
        'material',        // Untuk field: Material
        'plant',           // Untuk field: Plant
        'product',         // Untuk field: Product
        'quantity',       // Untuk field: In Coming (Quantity)
        'uom',             // Untuk field: Unit of Measure
        'date_production', // Untuk field: Date Production
        'status',          // (Optional) jika masih diperlukan untuk alur kerja
        'batch_number',    // (Optional)
        'expired_date',    // (Optional)
    ];

    // Casting tipe data agar format saat disimpan/diambil konsisten
    protected $casts = [
        'in_coming'       => 'decimal:3', // Menangani 3 angka di belakang koma
        'date_production' => 'date',      // Memastikan format tanggal Laravel
    ];
}