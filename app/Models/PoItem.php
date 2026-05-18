<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoItem extends Model
{
    protected $fillable = [
        'purchase_order_id', 'product_id', 'quantity', 
        'received_quantity', 'unit_price', 'total_price', 'notes'
    ];
    
    protected $casts = [
        'quantity' => 'decimal:2',
        'received_quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];
    
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    public function goodsReceiptItems()
    {
        return $this->hasMany(GrItem::class, 'po_item_id');
    }
}