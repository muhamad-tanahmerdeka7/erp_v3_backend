<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\StockController;
use App\Http\Controllers\Api\PurchaseOrderController;
use App\Http\Controllers\Api\GoodsReceiptController;
use App\Http\Controllers\Api\GoodsIssueController;

// Public routes
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    // Dashboard
    Route::get('/dashboard/stats', [DashboardController::class, 'getStats']);
    
    // Stock
    Route::get('/stock/overview', [StockController::class, 'overview']);
    Route::get('/stock/by-location', [StockController::class, 'getStockByLocation']);
    Route::get('/stock/product/{id}', [StockController::class, 'getStockByProduct']);
    
    // Purchase Order
    Route::get('/purchase-orders', [PurchaseOrderController::class, 'index']);
    Route::post('/purchase-orders', [PurchaseOrderController::class, 'store']);
    Route::get('/purchase-orders/{id}', [PurchaseOrderController::class, 'show']);
    Route::post('/purchase-orders/{id}/approve', [PurchaseOrderController::class, 'approve']);
    
    // Goods Receipt
    Route::get('/goods-receipts', [GoodsReceiptController::class, 'index']);
    Route::get('/goods-receipts/pending-pos', [GoodsReceiptController::class, 'getPendingPOs']);
    Route::get('/goods-receipts/pending-qc', [GoodsReceiptController::class, 'getPendingQC']);
    Route::get('/goods-receipts/{id}/for-qc', [GoodsReceiptController::class, 'getReceiptForQC']);
    Route::post('/goods-receipts', [GoodsReceiptController::class, 'store']);
    Route::get('/goods-receipts/{id}', [GoodsReceiptController::class, 'show']);
    Route::post('/goods-receipts/{id}/qc', [GoodsReceiptController::class, 'submitQC']);
    Route::post('/goods-receipts/{id}/post', [GoodsReceiptController::class, 'post']);
    
    // Goods Issue
    Route::get('/goods-issues', [GoodsIssueController::class, 'index']);
    Route::get('/goods-issues/available-stock', [GoodsIssueController::class, 'getAvailableStock']);
    Route::post('/goods-issues', [GoodsIssueController::class, 'store']);
    Route::get('/goods-issues/{id}', [GoodsIssueController::class, 'show']);
    Route::post('/goods-issues/{id}/approve', [GoodsIssueController::class, 'approve']);
    Route::post('/goods-issues/{id}/cancel', [GoodsIssueController::class, 'cancel']);
});