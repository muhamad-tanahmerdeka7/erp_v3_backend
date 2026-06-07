<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoodReceiptItem extends Model
{
    use HasFactory;

    protected $table = 'gr_items';

    // Masukkan semua field yang ada di migration gr_items
    protected $fillable = [
        'good_receipt_id',
        'product',
        'material_name',
        'qty',
        'location',
        'batch',
        'temperature',
        'expired_date',
        'remarks',
    ];

    /**
     * Relasi Balik (Belongs-To) ke tabel header Good Receipt
     */
    public function goodReceipt()
    {
        return $this->belongsTo(GoodReceipt::class, 'good_receipt_id');
    }
}