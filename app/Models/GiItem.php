<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiItem extends Model
{
    protected $fillable = [
        'goods_issue_id', 'product_id', 'batch_no', 
        'storage_location', 'quantity', 'issued_quantity'
    ];
    
    protected $casts = [
        'quantity' => 'decimal:2',
        'issued_quantity' => 'decimal:2',
    ];
    
    public function goodsIssue()
    {
        return $this->belongsTo(GoodsIssue::class);
    }
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}