<?php

use App\Http\Controllers\DocumentOrderController;
use App\Http\Controllers\GoodReceiptController;
use App\Http\Controllers\GoodIssueController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\ReportController; 
use App\Http\Controllers\PurchaseOrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check()
        ? redirect('/dashboard')
        : redirect('/login');
});

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

/*
|--------------------------------------------------------------------------
| AUTH AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /*
    |--------------------------------------------------------------------------
    | PURCHASE ORDER
    |--------------------------------------------------------------------------
    */
    
    Route::resource('purchase-order', PurchaseOrderController::class);
    
    Route::get('/purchase-order/search/{order}', [GoodReceiptController::class, 'searchOrder'])
        ->name('purchase-order.search');

    /*
    |--------------------------------------------------------------------------
    | GOOD RECEIPT & DOCUMENT ORDER
    |--------------------------------------------------------------------------
    */

    Route::get('/good-receipt/preview-pdf-all', [GoodReceiptController::class, 'previewPDFAll'])
        ->name('good-receipt.preview-pdf-all');
    
    Route::get('/good-receipt/export-pdf', [GoodReceiptController::class, 'exportPDF'])
        ->name('good-receipt.export-pdf');
    
    Route::get('/good-receipt/print-pdf/{id}', [GoodReceiptController::class, 'printPDF'])
        ->name('good-receipt.print-pdf');
    
    Route::get('/good-receipt/preview-pdf/{id}', [GoodReceiptController::class, 'previewPDF'])
        ->name('good-receipt.preview-pdf');
    
    // API untuk mengambil data product terbaru (untuk modal Item Product Full)
    Route::get('/good-receipt/product-data', [GoodReceiptController::class, 'getProductData'])
        ->name('good-receipt.product-data');
    
    // Route untuk search document order dengan query parameter
    Route::get('/document-order/search', [DocumentOrderController::class, 'search'])
        ->name('document-order.search');
    
    // Route untuk search document order dengan URL parameter (alternatif)
    Route::get('/document-order/search-param/{order}', [DocumentOrderController::class, 'searchByParam'])
        ->name('document-order.search.param');
    
    Route::resource('good-receipt', GoodReceiptController::class);
    
    Route::resource('document-order', DocumentOrderController::class);

    Route::get('/document-good-movement', [GoodReceiptController::class, 'index'])
        ->name('document-good-movement.index');

    /*
    |--------------------------------------------------------------------------
    | GOOD ISSUE
    |--------------------------------------------------------------------------
    */
    
    Route::resource('good-issue', GoodIssueController::class);

    /*
    |--------------------------------------------------------------------------
    | REPORTS & BATCH PROCESSING
    |--------------------------------------------------------------------------
    */
    
    Route::get('/reports/create-batch-production', [ReportController::class, 'createBatchProduction'])
        ->name('reports.create-batch-production');

    Route::post('/reports/process-batch', [ReportController::class, 'processBatch'])
        ->name('reports.process-batch');

    Route::get('/reports/print-batch', [ReportController::class, 'showPrintBatch'])
        ->name('reports.show-print-batch');

    Route::post('/reports/print-batch', [ReportController::class, 'printBatchAction'])
        ->name('reports.print-batch');

});