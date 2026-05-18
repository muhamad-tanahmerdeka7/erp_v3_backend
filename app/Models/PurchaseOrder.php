<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'po_number', 'supplier_id', 'created_by', 'approved_by', 
        'order_date', 'expected_delivery_date', 'approved_date', 
        'status', 'total_amount', 'notes', 'approval_notes'
    ];
    
    protected $casts = [
        'order_date' => 'date',
        'expected_delivery_date' => 'date',
        'approved_date' => 'date',
    ];
    
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    
    public function items()
    {
        return $this->hasMany(PoItem::class);
    }
    
    public function goodsReceipts()
    {
        return $this->hasMany(GoodsReceipt::class);
    }
}