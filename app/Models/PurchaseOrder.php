<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

  // app/Models/PurchaseOrder.php
    protected $fillable = [
        'order_number', 
        'material', 
        'plant', 
        'product', 
        'in_coming', 
        'uom', 
        'date_production',
        'ppic_number', // Tambahkan baris ini
    ];
}