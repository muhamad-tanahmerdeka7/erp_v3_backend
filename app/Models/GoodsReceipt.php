<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GoodsReceipt extends Model
{
    protected $fillable = [
        'gr_number', 'purchase_order_id', 'supplier_id', 'created_by', 'qc_checked_by',
        'receipt_date', 'qc_date', 'document_type', 'status', 'qc_status', 'qc_notes', 'notes'
    ];
    
    protected $casts = [
        'receipt_date' => 'date',
        'qc_date' => 'date',
    ];
    
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }
    
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function qcCheckedBy()
    {
        return $this->belongsTo(User::class, 'qc_checked_by');
    }
    
    public function items()
    {
        return $this->hasMany(GrItem::class);
    }
    
    public function submitForQC()
    {
        $this->status = 'QC Pending';
        $this->qc_status = 'Pending';
        $this->save();
    }
    
    public function performQC($qcData)
    {
        DB::transaction(function () use ($qcData) {
            foreach ($qcData['items'] as $itemData) {
                $grItem = \App\Models\GrItem::find($itemData['id']);
                if ($grItem) {
                    $grItem->qc_status = $itemData['qc_status'];
                    $grItem->qc_notes = $itemData['qc_notes'] ?? null;
                    
                    if ($itemData['qc_status'] == 'Passed') {
                        $grItem->accepted_quantity = $grItem->quantity;
                        $grItem->rejected_quantity = 0;
                    } elseif ($itemData['qc_status'] == 'Failed') {
                        $grItem->accepted_quantity = 0;
                        $grItem->rejected_quantity = $grItem->quantity;
                    } else {
                        $grItem->accepted_quantity = $itemData['accepted_quantity'] ?? $grItem->quantity;
                        $grItem->rejected_quantity = $itemData['rejected_quantity'] ?? 0;
                    }
                    $grItem->save();
                }
            }
            
            $totalItems = $this->items->count();
            $passedItems = $this->items->where('qc_status', 'Passed')->count();
            $failedItems = $this->items->where('qc_status', 'Failed')->count();
            
            if ($totalItems > 0) {
                if ($passedItems == $totalItems) {
                    $this->qc_status = 'Passed';
                    $this->status = 'QC Approved';
                } elseif ($failedItems == $totalItems) {
                    $this->qc_status = 'Failed';
                    $this->status = 'QC Rejected';
                } else {
                    $this->qc_status = 'Partial';
                    $this->status = 'QC Approved';
                }
            }
            
            $this->qc_date = now();
            $this->qc_notes = $qcData['qc_notes'] ?? null;
            $this->save();
        });
    }
    
    public function post()
    {
        DB::transaction(function () {
            foreach ($this->items as $item) {
                // Handle accepted items
                $acceptedQty = $item->accepted_quantity ?? ($item->qc_status == 'Passed' ? $item->quantity : 0);
                if ($acceptedQty > 0) {
                    // Gunakan namespace lengkap
                    $stock = \App\Models\Stock::firstOrCreate(
                        [
                            'product_id' => $item->product_id,
                            'batch_no' => $item->batch_no,
                            'storage_location' => $item->storage_location,
                        ],
                        [
                            'quantity' => 0,
                            'reserved_quantity' => 0,
                            'blocked_quantity' => 0,
                            'status' => 'Available'
                        ]
                    );
                    
                    $stock->quantity += $acceptedQty;
                    $stock->save();
                    
                    // Update PO item received quantity
                    if ($item->po_item_id) {
                        $poItem = \App\Models\PoItem::find($item->po_item_id);
                        if ($poItem) {
                            $poItem->received_quantity += $acceptedQty;
                            $poItem->save();
                        }
                    }
                }
                
                // Handle rejected items
                $rejectedQty = $item->rejected_quantity ?? ($item->qc_status == 'Failed' ? $item->quantity : 0);
                if ($rejectedQty > 0) {
                    \App\Models\Stock::create([
                        'product_id' => $item->product_id,
                        'batch_no' => $item->batch_no . '-REJ',
                        'storage_location' => 'REJECTED',
                        'quantity' => $rejectedQty,
                        'status' => 'Damaged'
                    ]);
                }
            }
            
            // Update PO status
            if ($this->purchase_order_id) {
                $po = $this->purchaseOrder;
                if ($po) {
                    $totalReceived = $po->items()->sum('received_quantity');
                    $totalOrdered = $po->items()->sum('quantity');
                    
                    if ($totalOrdered > 0) {
                        if ($totalReceived >= $totalOrdered) {
                            $po->status = 'Completed';
                        } elseif ($totalReceived > 0) {
                            $po->status = 'Partially Received';
                        }
                        $po->save();
                    }
                }
            }
            
            $this->status = 'Posted';
            $this->save();
        });
    }
}