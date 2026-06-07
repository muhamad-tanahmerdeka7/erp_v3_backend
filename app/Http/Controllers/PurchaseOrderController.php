<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\DocumentOrder;
use App\Models\BatchOrder; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PurchaseOrderController extends Controller
{
    /**
     * Menampilkan daftar PO dengan fitur filter berdasarkan PPIC
     */
    public function index(Request $request)
    {
        // Mulai query
        $query = PurchaseOrder::query();

        // Terapkan filter jika ada input ppic_number
        if ($request->filled('ppic_number')) {
            $query->where('ppic_number', 'like', '%' . $request->ppic_number . '%');
        }

        // Ambil data terbaru
        $orders = $query->latest()->get();

        return view('purchase-order.index', compact('orders'));
    }

    public function create()
    {
        return view('purchase-order.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_number'    => 'required|unique:purchase_orders,order_number',
            'material'        => 'required|string',
            'plant'           => 'required|string',
            'product'         => 'required|string',
            'in_coming'       => 'required|numeric|min:0',
            'uom'             => 'required|string',
            'date_production' => 'required|date',
        ]);

        // Generate PPIC Number otomatis: 5000 + YYYYMMDD
        $validated['ppic_number'] = '5000' . date('Ymd', strtotime($validated['date_production']));

        DB::beginTransaction();
        try {
            // 1. Simpan ke Purchase Order
            $po = PurchaseOrder::create($validated);

            // 2. Sinkronisasi ke Document Order
            DocumentOrder::create([
                'order'           => $po->order_number,
                'material'        => $po->material,
                'production_date' => $po->date_production,
                'product'         => $po->product,
                'in_coming'       => $po->in_coming,
                'total_qty'       => 0,
            ]);

            // 3. Sinkronisasi ke Batch Report
            BatchOrder::create([
                'order_number'    => $po->order_number,
                'material'        => $po->material,
                'plant'           => $po->plant,
                'product'         => $po->product,
                'quantity'        => $po->in_coming,
                'uom'             => $po->uom,
                'date_production' => $po->date_production,
                'status'          => 'Pending',
            ]);

            DB::commit();
            return redirect()->route('purchase-order.index')->with('success', 'Data berhasil disimpan.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal Simpan PO: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal simpan: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        DB::beginTransaction();
        try {
            DocumentOrder::where('order', $purchaseOrder->order_number)->delete();
            BatchOrder::where('order_number', $purchaseOrder->order_number)->delete();
            $purchaseOrder->delete();
            
            DB::commit();
            return back()->with('success', 'Data berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal hapus: ' . $e->getMessage()]);
        }
    }
}