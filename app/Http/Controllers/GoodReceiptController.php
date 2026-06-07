<?php

namespace App\Http\Controllers;

use App\Models\GoodReceipt;
use App\Models\GoodReceiptItem;
use App\Models\PurchaseOrder;
use App\Models\DocumentOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class GoodReceiptController extends Controller
{
    public function index(Request $request)
    {
        $query = GoodReceipt::with('items')->latest();

        if ($request->filled('order_reference')) {
            $query->where('order_reference', $request->order_reference);
        }

        $receipts = $query->paginate(20);
        $orders = DocumentOrder::pluck('order')->unique();
        
        // Prepare product data for modal
        $productData = [];
        foreach ($receipts as $receipt) {
            foreach ($receipt->items as $item) {
                $productData[] = [
                    'ref_order' => $receipt->order_reference ?? '-',
                    'gr_order' => $receipt->gr_number,
                    'vehicle_code' => $receipt->vehicle_code ?? '-',
                    'license_plate' => $receipt->license_plate ?? '-',
                    'warehouse' => $receipt->warehouse ?? '-',
                    'product' => $item->material_name,
                    'batch' => $item->batch ?? '-',
                    'location' => $item->location ?? '-',
                    'qty' => $item->qty,
                    'production_date' => $receipt->production_date,
                    'posting_date' => $receipt->posting_date
                ];
            }
        }

        return view('good-receipt.index', compact('receipts', 'orders', 'productData'));
    }

    /**
     * SEARCH ORDER - Untuk mencari Document Order berdasarkan order number
     */
    public function searchOrder(Request $request)
    {
        $orderNumber = $request->get('order');
        
        if (!$orderNumber) {
            return response()->json([
                'success' => false,
                'message' => 'Order number is required'
            ], 400);
        }
        
        $documentOrder = DocumentOrder::where('order', 'like', "%{$orderNumber}%")->first();

        if (!$documentOrder) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'order' => $documentOrder->order,
            'product' => $documentOrder->product,
            'material' => $documentOrder->material,
            'production_date' => $documentOrder->production_date,
            'total_qty' => $documentOrder->total_qty,
            'in_coming' => $documentOrder->in_coming
        ]);
    }

    /**
     * API untuk mengambil data product terbaru (untuk modal Item Product Full)
     * DIPERBAIKI: Menghapus latest() dan menambahkan debug log
     */
    public function getProductData(Request $request)
    {
        // Ambil semua data tanpa latest() agar tidak ada data yang terlewat
        $query = GoodReceipt::with('items');
        
        if ($request->filled('order_reference')) {
            $query->where('order_reference', $request->order_reference);
        }
        
        $receipts = $query->get();
        
        $productData = [];
        foreach ($receipts as $receipt) {
            foreach ($receipt->items as $item) {
                $productData[] = [
                    'ref_order' => $receipt->order_reference ?? '-',
                    'gr_order' => $receipt->gr_number,
                    'vehicle_code' => $receipt->vehicle_code ?? '-',
                    'license_plate' => $receipt->license_plate ?? '-',
                    'warehouse' => $receipt->warehouse ?? '-',
                    'product' => $item->material_name,
                    'batch' => $item->batch ?? '-',
                    'location' => $item->location ?? '-',
                    'qty' => (float) $item->qty,
                    'production_date' => $receipt->production_date,
                    'posting_date' => $receipt->posting_date
                ];
            }
        }
        
        // Debug log untuk memastikan data terkirim
        \Illuminate\Support\Facades\Log::info('getProductData - Total items: ' . count($productData));
        \Illuminate\Support\Facades\Log::info('getProductData - Order filter: ' . ($request->filled('order_reference') ? $request->order_reference : 'none'));
        
        return response()->json($productData);
    }

    public function create()
    {
        $datePrefix = date('Ymd');
        $lastReceipt = GoodReceipt::where('gr_number', 'LIKE', "GR-{$datePrefix}-%")->latest()->first();
        $newNumber = $lastReceipt ? str_pad((int) substr($lastReceipt->gr_number, -3) + 1, 3, '0', STR_PAD_LEFT) : '001';
        $grNumber = "GR-{$datePrefix}-{$newNumber}";

        return view('good-receipt.create', compact('grNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gr_number'       => 'required|unique:good_receipts,gr_number',
            'order_reference' => 'required|exists:document_orders,order',
            'items'           => 'required|array|min:1',
            'items.*.material_name' => 'required|string',
            'items.*.qty'           => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $goodReceipt = GoodReceipt::create([
                'gr_number'         => $request->gr_number,
                'order_reference'   => $request->order_reference,
                'production_date'   => $request->production_date,
                'posting_date'      => $request->posting_date,
                'material_document' => $request->material_document,
                'vehicle_code'      => $request->vehicle_code,
                'license_plate'     => $request->license_plate,
                'warehouse'         => $request->warehouse,
                'driver_name'       => $request->driver_name,
                'logistic_pic'      => $request->logistic_pic,
                'temperature_1'     => $request->temperature_1,
                'temperature_2'     => $request->temperature_2,
                'temperature_3'     => $request->temperature_3,
                'remarks'           => $request->remarks,
            ]);

            $totalQty = 0;
            foreach ($request->items as $item) {
                if (!empty($item['material_name'])) {
                    $goodReceipt->items()->create([
                        'material_name' => $item['material_name'],
                        'batch'         => $item['batch'] ?? '-',
                        'qty'           => (float)($item['qty'] ?? 0),
                        'location'      => $item['location'] ?? '-',
                        'product'       => $item['product'] ?? null,
                        'temperature'   => $item['temperature'] ?? null,
                        'expired_date'  => $item['expired_date'] ?? null,
                        'remarks'       => $item['remarks'] ?? null,
                    ]);
                    $totalQty += (float)($item['qty'] ?? 0);
                }
            }

            $documentOrder = DocumentOrder::where('order', $request->order_reference)->first();
            if ($documentOrder) {
                $documentOrder->increment('total_qty', $totalQty);
            }

            DB::commit();
            return redirect()->route('good-receipt.index')->with('success', 'Data berhasil disimpan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $receipt = GoodReceipt::with('items')->findOrFail($id);
        return view('good-receipt.show', compact('receipt'));
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $receipt = GoodReceipt::findOrFail($id);
            $totalQty = $receipt->items->sum('qty');
            
            $documentOrder = DocumentOrder::where('order', $receipt->order_reference)->first();
            if ($documentOrder) {
                $documentOrder->decrement('total_qty', $totalQty);
            }
            
            $receipt->items()->delete();
            $receipt->delete();
            
            DB::commit();
            return redirect()->route('good-receipt.index')->with('success', 'Data berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $receipt = GoodReceipt::with('items')->findOrFail($id);
        return view('good-receipt.edit', compact('receipt'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'order_reference' => 'required|exists:document_orders,order',
            'items'           => 'required|array|min:1',
            'items.*.material_name' => 'required|string',
            'items.*.qty'           => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();
            $receipt = GoodReceipt::findOrFail($id);
            $oldTotalQty = $receipt->items->sum('qty');
            
            $receipt->update($request->except(['items', '_token', '_method']));
            
            $receipt->items()->delete();
            $newTotalQty = 0;
            
            foreach ($request->items as $item) {
                if (!empty($item['material_name'])) {
                    $receipt->items()->create([
                        'material_name' => $item['material_name'],
                        'batch'         => $item['batch'] ?? '-',
                        'qty'           => (float)($item['qty'] ?? 0),
                        'location'      => $item['location'] ?? '-',
                        'product'       => $item['product'] ?? null,
                        'temperature'   => $item['temperature'] ?? null,
                        'expired_date'  => $item['expired_date'] ?? null,
                        'remarks'       => $item['remarks'] ?? null,
                    ]);
                    $newTotalQty += (float)($item['qty'] ?? 0);
                }
            }
            
            $qtyDifference = $newTotalQty - $oldTotalQty;
            if ($qtyDifference != 0) {
                $documentOrder = DocumentOrder::where('order', $request->order_reference)->first();
                if ($documentOrder) {
                    $documentOrder->increment('total_qty', $qtyDifference);
                }
            }
            
            DB::commit();
            return redirect()->route('good-receipt.index')->with('success', 'Data berhasil diupdate!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
        }
    }

    // Method PDF
    public function exportPDF(Request $request)
    {
        $query = GoodReceipt::with('items')->latest();
        if ($request->filled('order_reference')) { 
            $query->where('order_reference', $request->order_reference); 
        }
        $receipts = $query->get();
        $grandTotal = $receipts->sum(fn($r) => $r->items->sum('qty'));
        return Pdf::loadView('good-receipt.pdf', compact('receipts', 'grandTotal'))->download('receipts.pdf');
    }

    public function previewPDFAll(Request $request)
    {
        $query = GoodReceipt::with('items')->latest();
        if ($request->filled('order_reference')) { 
            $query->where('order_reference', $request->order_reference); 
        }
        $receipts = $query->get();
        $grandTotal = $receipts->sum(fn($r) => $r->items->sum('qty'));
        return Pdf::loadView('good-receipt.pdf', compact('receipts', 'grandTotal'))->stream();
    }

    public function printPDF($id)
    {
        $receipt = GoodReceipt::with('items')->findOrFail($id);
        return Pdf::loadView('good-receipt.single-pdf', compact('receipt'))->download('GR-' . $receipt->gr_number . '.pdf');
    }

    public function previewPDF($id)
    {
        $receipt = GoodReceipt::with('items')->findOrFail($id);
        return Pdf::loadView('good-receipt.single-pdf', compact('receipt'))->stream();
    }
}