<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GoodsIssue;
use App\Models\GiItem;
use App\Models\Stock;
use App\Models\CostCenter;
// use App\Models\ProductionOrder; // Comment this first
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GoodsIssueController extends Controller
{
    public function index(Request $request)
    {
        $issues = GoodsIssue::with(['costCenter', 'createdBy', 'approvedBy', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return response()->json([
            'success' => true,
            'data' => $issues
        ]);
    }
    
    public function getAvailableStock()
    {
        $stocks = Stock::with('product')
            ->where('quantity', '>', 0)
            ->where('status', 'Available')
            ->get()
            ->groupBy('product_id')
            ->map(function($group) {
                $product = $group->first()->product;
                return [
                    'product' => [
                        'id' => $product->id,
                        'code' => $product->code,
                        'name' => $product->name,
                        'unit' => $product->unit,
                    ],
                    'total_available' => $group->sum('quantity'),
                    'batches' => $group->map(function($stock) {
                        return [
                            'id' => $stock->id,
                            'batch_no' => $stock->batch_no,
                            'storage_location' => $stock->storage_location,
                            'available_quantity' => $stock->quantity - $stock->reserved_quantity,
                            'expiry_date' => $stock->expiry_date ? $stock->expiry_date->format('Y-m-d') : null
                        ];
                    })->values()
                ];
            })->values();
            
        return response()->json([
            'success' => true,
            'data' => $stocks
        ]);
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'issue_type' => 'required|in:Production,Sales,Transfer,Return',
            'issue_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.batch_no' => 'required|string',
            'items.*.storage_location' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
        ]);
        
        $user = $request->user();
        
        DB::transaction(function () use ($request, $user) {
            $giNumber = $this->generateGINumber();
            
            // Validate stock availability for each item
            foreach ($request->items as $item) {
                $stock = Stock::where([
                    'product_id' => $item['product_id'],
                    'batch_no' => $item['batch_no'],
                    'storage_location' => $item['storage_location'],
                    'status' => 'Available'
                ])->first();
                
                if (!$stock) {
                    throw new \Exception("Stock not found for product ID: {$item['product_id']}, batch: {$item['batch_no']}");
                }
                
                $availableQty = $stock->quantity - $stock->reserved_quantity;
                if ($availableQty < $item['quantity']) {
                    throw new \Exception("Insufficient stock for product batch {$item['batch_no']}. Available: {$availableQty}, Requested: {$item['quantity']}");
                }
            }
            
            // Determine status based on user role
            $status = ($user->hasRole('admin') || $user->hasRole('manager')) ? 'Approved' : 'Pending Approval';
            
            // Create Goods Issue
            $gi = GoodsIssue::create([
                'gi_number' => $giNumber,
                'issue_type' => $request->issue_type,
                'cost_center_id' => $request->cost_center_id,
                'production_order_id' => $request->production_order_id ?? null, // Allow null
                'created_by' => $user->id,
                'issue_date' => $request->issue_date,
                'status' => $status,
                'notes' => $request->notes
            ]);
            
            // Create GI Items
            foreach ($request->items as $item) {
                GiItem::create([
                    'goods_issue_id' => $gi->id,
                    'product_id' => $item['product_id'],
                    'batch_no' => $item['batch_no'],
                    'storage_location' => $item['storage_location'],
                    'quantity' => $item['quantity'],
                ]);
            }
            
            // If already approved, post immediately
            if ($status === 'Approved') {
                $gi->post();
            }
        });
        
        return response()->json([
            'success' => true,
            'message' => 'Goods Issue created successfully'
        ]);
    }
    
    public function show($id)
    {
        $gi = GoodsIssue::with(['costCenter', 'createdBy', 'approvedBy', 'items.product'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $gi
        ]);
    }
    
    public function approve($id, Request $request)
    {
        $gi = GoodsIssue::findOrFail($id);
        
        if ($gi->status !== 'Pending Approval') {
            return response()->json([
                'success' => false,
                'message' => 'Goods Issue is not pending approval'
            ], 400);
        }
        
        try {
            DB::transaction(function () use ($gi, $request) {
                $gi->approved_by = $request->user()->id;
                $gi->approve();
                $gi->post();
            });
            
            return response()->json([
                'success' => true,
                'message' => 'Goods Issue approved and posted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
    
    public function cancel($id, Request $request)
    {
        $gi = GoodsIssue::findOrFail($id);
        
        if (!in_array($gi->status, ['Draft', 'Pending Approval'])) {
            return response()->json([
                'success' => false,
                'message' => 'Goods Issue cannot be cancelled'
            ], 400);
        }
        
        $gi->status = 'Cancelled';
        $gi->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Goods Issue cancelled successfully'
        ]);
    }
    
    private function generateGINumber()
    {
        $lastGI = GoodsIssue::orderBy('id', 'desc')->first();
        $number = $lastGI ? intval(substr($lastGI->gi_number, -6)) + 1 : 1;
        return 'GI-' . date('Ym') . '-' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }
}