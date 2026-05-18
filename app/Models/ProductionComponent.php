<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionComponent extends Model
{
    protected $fillable = [
        'production_order_id', 'product_id', 'required_quantity', 'issued_quantity'
    ];
    
    protected $casts = [
        'required_quantity' => 'decimal:2',
        'issued_quantity' => 'decimal:2',
    ];
    
    public function productionOrder()
    {
        return $this->belongsTo(ProductionOrder::class);
    }
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}