<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoodReceipt extends Model
{
    use HasFactory;

    protected $table = 'good_receipts';

    // Sesuaikan dengan nama kolom yang persis ada di file migration
    protected $fillable = [
        'gr_number',
        'order_reference', // <--- TAMBAHKAN BARIS INI
        'production_date',
        'delivery_date',
        'posting_date',
        'vehicle_code',
        'license_plate',
        'driver_name',
        'warehouse',
        'material_document',
        'logistic_pic',
        'temperature_1',
        'temperature_2',
        'temperature_3',
        'remarks',
    ];

    /**
     * Relasi One-to-Many ke tabel items
     */
    public function items()
    {
        return $this->hasMany(GoodReceiptItem::class, 'good_receipt_id');
    }
}