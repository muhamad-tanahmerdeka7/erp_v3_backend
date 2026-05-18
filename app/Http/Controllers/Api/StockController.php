<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function overview(Request $request)
    {
        $products = Product::with(['stocks' => function($query) {
            $query->select('product_id', 'batch_no', 'storage_location', 'quantity', 'blocked_quantity', 'expiry_date', 'status');
        }])->get();
        
        $products = $products->map(function($product) {
            $product->total_stock = $product->getTotalStockAttribute();
            $product->available_stock = $product->getAvailableStockAttribute();
            return $product;
        });
        
        $totalStock = $products->sum('total_stock');
        $totalValue = $products->sum(function($product) {
            return $product->total_stock * $product->average_cost;
        });
        
        $lowStockItems = $products->filter(function($product) {
            return $product->total_stock <= $product->min_stock;
        })->values();
        
        return response()->json([
            'success' => true,
            'data' => [
                'products' => $products,
                'summary' => [
                    'total_products' => $products->count(),
                    'total_stock' => $totalStock,
                    'total_value' => $totalValue,
                    'low_stock_count' => $lowStockItems->count(),
                ],
                'low_stock_items' => $lowStockItems
            ]
        ]);
    }
    
    public function getStockByLocation(Request $request)
    {
        $stocks = Stock::with('product')
            ->when($request->storage_location, function($query, $location) {
                return $query->where('storage_location', $location);
            })
            ->get()
            ->groupBy('storage_location');
            
        return response()->json([
            'success' => true,
            'data' => $stocks
        ]);
    }
    
    public function getStockByProduct($id)
    {
        $product = Product::with(['stocks' => function($query) {
            $query->where('quantity', '>', 0);
        }])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => [
                'product' => $product,
                'total_stock' => $product->getTotalStockAttribute(),
                'available_stock' => $product->getAvailableStockAttribute(),
                'batches' => $product->stocks
            ]
        ]);
    }
}