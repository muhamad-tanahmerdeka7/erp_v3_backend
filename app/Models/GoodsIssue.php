<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\Stock;  // <-- TAMBAHKAN INI
use App\Models\GrItem;  // <-- TAMBAHKAN INI
use App\Models\PoItem;  // 
class GoodsIssue extends Model
{
    protected $fillable = [
        'gi_number', 'issue_type', 'production_order_id', 'cost_center_id',
        'created_by', 'approved_by', 'issue_date', 'status', 'notes'
    ];
    
    protected $casts = [
        'issue_date' => 'date',
    ];
    
    public function costCenter()
    {
        return $this->belongsTo(CostCenter::class);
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
        return $this->hasMany(GiItem::class);
    }
    
    // Comment this if ProductionOrder table doesn't exist yet
    // public function productionOrder()
    // {
    //     return $this->belongsTo(ProductionOrder::class);
    // }
    
    public function approve()
    {
        $this->status = 'Approved';
        $this->save();
    }
    
    public function post()
    {
        DB::transaction(function () {
            foreach ($this->items as $item) {
                $stock = Stock::where([
                    'product_id' => $item->product_id,
                    'batch_no' => $item->batch_no,
                    'storage_location' => $item->storage_location,
                ])->first();
                
                if (!$stock) {
                    throw new \Exception("Stock not found for product ID: {$item->product_id}, batch: {$item->batch_no}");
                }
                
                if ($stock->quantity < $item->quantity) {
                    throw new \Exception("Insufficient stock for product batch {$item->batch_no}. Available: {$stock->quantity}, Requested: {$item->quantity}");
                }
                
                $stock->quantity -= $item->quantity;
                $stock->save();
                
                $item->issued_quantity = $item->quantity;
                $item->save();
            }
            
            $this->status = 'Posted';
            $this->save();
        });
    }
}