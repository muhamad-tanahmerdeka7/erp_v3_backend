<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = [
        'product_id', 'batch_no', 'storage_location', 'rack_position', 
        'quantity', 'reserved_quantity', 'blocked_quantity', 
        'production_date', 'expiry_date', 'status'
    ];
    
    protected $casts = [
        'production_date' => 'date',
        'expiry_date' => 'date',
        'quantity' => 'decimal:2',
        'reserved_quantity' => 'decimal:2',
        'blocked_quantity' => 'decimal:2',
    ];
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    public function addStock($quantity)
    {
        $this->quantity += $quantity;
        $this->save();
        return $this;
    }
    
    public function reduceStock($quantity)
    {
        if ($this->quantity >= $quantity) {
            $this->quantity -= $quantity;
            $this->save();
            return true;
        }
        return false;
    }
    
    public function reserve($quantity)
    {
        $available = $this->quantity - $this->reserved_quantity;
        if ($available >= $quantity) {
            $this->reserved_quantity += $quantity;
            $this->save();
            return true;
        }
        return false;
    }
    
    public function releaseReserve($quantity)
    {
        $this->reserved_quantity -= min($this->reserved_quantity, $quantity);
        $this->save();
        return $this;
    }
}