<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentOrder extends Model
{
    use HasFactory;

    protected $table = 'document_orders';

    protected $fillable = [
        'production_date',
        'order',
        'material',
        'product',
        'in_coming', // <--- ganti di sini
        'total_qty',
    ];
}