<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'code', 'name', 'category', 'unit', 'weight', 'specifications', 
        'image_url', 'min_stock', 'max_stock', 'reorder_point', 'average_cost'
    ];
    
    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
    
    public function getTotalStockAttribute()
    {
        return $this->stocks()->where('status', 'Available')->sum('quantity');
    }
    
    public function getAvailableStockAttribute()
    {
        return $this->stocks()->where('status', 'Available')->sum('quantity') - 
               $this->stocks()->sum('reserved_quantity');
    }
    
    public function getBlockedStockAttribute()
    {
        return $this->stocks()->where('status', 'Blocked')->sum('blocked_quantity');
    }
}