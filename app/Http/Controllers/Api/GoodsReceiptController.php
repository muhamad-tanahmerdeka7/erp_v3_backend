<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GoodsReceipt;
use App\Models\GrItem;
use App\Models\PurchaseOrder;
use App\Models\PoItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GoodsReceiptController extends Controller
{
    public function index(Request $request)
    {
        $receipts = GoodsReceipt::with(['supplier', 'purchaseOrder', 'createdBy', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return response()->json([
            'success' => true,
            'data' => $receipts
        ]);
    }
    
    public function getPendingPOs()
    {
        $pendingPOs = PurchaseOrder::with(['supplier', 'items.product'])
            ->whereIn('status', ['Approved', 'Open', 'Partially Received'])
            ->get()
            ->map(function($po) {
                $po->pending_items = $po->items->filter(function($item) {
                    return $item->received_quantity < $item->quantity;
                })->values();
                return $po;
            });
            
        return response()->json([
            'success' => true,
            'data' => $pendingPOs
        ]);
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'receipt_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.batch_no' => 'required|string',
            'items.*.storage_location' => 'required|string',
        ]);
        
        $user = $request->user();
        
        DB::transaction(function () use ($request, $user) {
            $grNumber = $this->generateGRNumber();
            
            $gr = GoodsReceipt::create([
                'gr_number' => $grNumber,
                'purchase_order_id' => $request->purchase_order_id,
                'supplier_id' => $request->supplier_id,
                'created_by' => $user->id,
                'receipt_date' => $request->receipt_date,
                'document_type' => $request->purchase_order_id ? 'PO' : 'Non-PO',
                'status' => 'Draft',
                'notes' => $request->notes
            ]);
            
            foreach ($request->items as $item) {
                GrItem::create([
                    'goods_receipt_id' => $gr->id,
                    'product_id' => $item['product_id'],
                    'po_item_id' => $item['po_item_id'] ?? null,
                    'quantity' => $item['quantity'],
                    'batch_no' => $item['batch_no'],
                    'storage_location' => $item['storage_location'],
                    'production_date' => $item['production_date'] ?? null,
                    'expiry_date' => $item['expiry_date'] ?? null,
                ]);
            }
            
            $gr->submitForQC();
        });
        
        return response()->json([
            'success' => true,
            'message' => 'Goods Receipt created and submitted for QC'
        ]);
    }
    
    public function getPendingQC()
    {
        $pendingQC = GoodsReceipt::with(['supplier', 'items.product', 'createdBy'])
            ->where('status', 'QC Pending')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return response()->json([
            'success' => true,
            'data' => $pendingQC
        ]);
    }
    
    public function getReceiptForQC($id)
    {
        $receipt = GoodsReceipt::with(['supplier', 'items.product', 'createdBy'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $receipt
        ]);
    }
    
    public function submitQC(Request $request, $id)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:gr_items,id',
            'items.*.qc_status' => 'required|in:Pending,Passed,Failed',
        ]);
        
        $receipt = GoodsReceipt::findOrFail($id);
        
        if ($receipt->status !== 'QC Pending') {
            return response()->json([
                'success' => false,
                'message' => 'Goods Receipt is not pending QC'
            ], 400);
        }
        
        $receipt->performQC([
            'items' => $request->items,
            'qc_notes' => $request->qc_notes
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'QC inspection completed successfully'
        ]);
    }
    
    public function post($id)
    {
        $receipt = GoodsReceipt::findOrFail($id);
        
        if ($receipt->status !== 'QC Approved') {
            return response()->json([
                'success' => false,
                'message' => 'Goods Receipt must be QC Approved first. Current status: ' . $receipt->status
            ], 400);
        }
        
        try {
            $receipt->post();
            
            return response()->json([
                'success' => true,
                'message' => 'Goods Receipt posted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
    
    public function show($id)
    {
        $receipt = GoodsReceipt::with(['supplier', 'purchaseOrder', 'createdBy', 'qcCheckedBy', 'items.product'])
            ->findOrFail($id);
            
        return response()->json([
            'success' => true,
            'data' => $receipt
        ]);
    }
    
    private function generateGRNumber()
    {
        $lastGR = GoodsReceipt::orderBy('id', 'desc')->first();
        $number = $lastGR ? intval(substr($lastGR->gr_number, -6)) + 1 : 1;
        return 'GR-' . date('Ym') . '-' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }
}