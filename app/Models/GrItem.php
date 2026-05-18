<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrItem extends Model
{
    protected $fillable = [
        'goods_receipt_id', 'product_id', 'po_item_id', 'quantity',
        'accepted_quantity', 'rejected_quantity', 'batch_no', 
        'storage_location', 'rack_position', 'production_date', 
        'expiry_date', 'qc_status', 'qc_notes'
    ];
    
    protected $casts = [
        'quantity' => 'decimal:2',
        'accepted_quantity' => 'decimal:2',
        'rejected_quantity' => 'decimal:2',
        'production_date' => 'date',
        'expiry_date' => 'date',
    ];
    
    public function goodsReceipt()
    {
        return $this->belongsTo(GoodsReceipt::class);
    }
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    public function poItem()
    {
        return $this->belongsTo(PoItem::class, 'po_item_id');
    }
}