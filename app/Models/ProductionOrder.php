<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionOrder extends Model
{
    protected $fillable = [
        'production_order_number', 'product_code', 'product_name', 
        'planned_quantity', 'produced_quantity', 'defect_quantity',
        'start_date', 'end_date', 'status', 'created_by', 'notes'
    ];
    
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'planned_quantity' => 'decimal:2',
        'produced_quantity' => 'decimal:2',
        'defect_quantity' => 'decimal:2',
    ];
    
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function components()
    {
        return $this->hasMany(ProductionComponent::class);
    }
    
    public function goodsIssues()
    {
        return $this->hasMany(GoodsIssue::class);
    }
}