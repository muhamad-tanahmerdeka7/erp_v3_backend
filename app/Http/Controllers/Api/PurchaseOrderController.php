<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Models\PoItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseOrder::with(['supplier', 'createdBy', 'items.product']);
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->date_from) {
            $query->whereDate('order_date', '>=', $request->date_from);
        }
        
        if ($request->date_to) {
            $query->whereDate('order_date', '<=', $request->date_to);
        }
        
        $orders = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'expected_delivery_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);
        
        $user = $request->user();
        
        DB::transaction(function () use ($request, $user) {
            $poNumber = $this->generatePONumber();
            $totalAmount = 0;
            
            foreach ($request->items as $item) {
                $totalAmount += $item['quantity'] * $item['unit_price'];
            }
            
            $status = $user->hasRole('admin') || $user->hasRole('manager') ? 'Approved' : 'Pending Approval';
            
            $po = PurchaseOrder::create([
                'po_number' => $poNumber,
                'supplier_id' => $request->supplier_id,
                'created_by' => $user->id,
                'order_date' => now(),
                'expected_delivery_date' => $request->expected_delivery_date,
                'status' => $status,
                'total_amount' => $totalAmount,
                'notes' => $request->notes
            ]);
            
            foreach ($request->items as $item) {
                PoItem::create([
                    'purchase_order_id' => $po->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ]);
            }
        });
        
        return response()->json([
            'success' => true,
            'message' => 'Purchase Order created successfully'
        ]);
    }
    
    public function show($id)
    {
        $po = PurchaseOrder::with(['supplier', 'createdBy', 'approvedBy', 'items.product'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $po
        ]);
    }
    
    public function approve($id, Request $request)
    {
        $po = PurchaseOrder::findOrFail($id);
        
        if ($po->status !== 'Pending Approval') {
            return response()->json([
                'success' => false,
                'message' => 'Purchase Order is not pending approval'
            ], 400);
        }
        
        $po->status = 'Approved';
        $po->approved_by = $request->user()->id;
        $po->approved_date = now();
        $po->approval_notes = $request->notes;
        $po->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Purchase Order approved successfully'
        ]);
    }
    
    private function generatePONumber()
    {
        $lastPO = PurchaseOrder::orderBy('id', 'desc')->first();
        $number = $lastPO ? intval(substr($lastPO->po_number, -6)) + 1 : 1;
        return 'PO-' . date('Ym') . '-' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }
}