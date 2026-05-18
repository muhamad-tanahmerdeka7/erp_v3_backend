<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'code', 'name', 'contact_person', 'phone', 'email', 
        'address', 'tax_number', 'payment_terms', 'credit_limit', 'is_active'
    ];
    
    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }
    
    public function goodsReceipts()
    {
        return $this->hasMany(GoodsReceipt::class);
    }
}