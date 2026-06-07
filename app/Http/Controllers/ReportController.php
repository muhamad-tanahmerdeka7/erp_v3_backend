<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\BatchOrder; 
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Halaman 1: Tampil Data Pending
     */
    public function createBatchProduction(Request $request)
    {
        $query = BatchOrder::where('status', 'Pending');

        if ($request->filled('date_production')) {
            $query->whereDate('date_production', $request->date_production);
        }

        $reports = $query->orderBy('created_at', 'desc')->paginate(50);

        return view('reports.create-batch-production', compact('reports'));
    }

    /**
     * Aksi Tombol: Process Batch
     */
    public function processBatch(Request $request)
    {
        $request->validate([
            'order_ids'   => 'required|array|size:1', 
            'order_ids.*' => 'exists:batch_orders,id', 
        ], [
            'order_ids.required' => 'Pilih satu baris data untuk diproses.',
            'order_ids.size'     => 'Anda hanya boleh memilih 1 produk.',
        ]);

        $selectedId = $request->input('order_ids')[0];

        DB::beginTransaction();
        
        try {
            $order = BatchOrder::findOrFail($selectedId);
            $originalOrderNumber = $order->order_number;
            
            // Konfigurasi Penomoran Otomatis
            $baseDate = Carbon::create(2026, 5, 27);
            $prodDate = Carbon::parse($order->date_production ?? now());
            $diffDays = $baseDate->diffInDays($prodDate, false);
            $codeNumber = 147 + $diffDays; 
            
            for ($i = 1; $i <= 20; $i++) {
                $sequence = str_pad($i, 2, '0', STR_PAD_LEFT);
                $batchNumber = $sequence . 'F' . $codeNumber; 
                
                $expiredDate = $order->date_production 
                    ? Carbon::parse($order->date_production)->addYear() 
                    : now()->addYear();

                if ($i == 1) {
                    $order->update([
                        'status'       => 'Processed',
                        'batch_number' => $batchNumber,
                        'expired_date' => $expiredDate,
                        'updated_at'   => now(),
                    ]);
                } else {
                    BatchOrder::create([
                        'order_number'    => $originalOrderNumber . '-' . $i, 
                        'material'        => $order->material,
                        'plant'           => $order->plant,
                        'product'         => $order->product,
                        'quantity'        => $order->quantity,
                        'uom'             => $order->uom,
                        'date_production' => $order->date_production,
                        'status'          => 'Processed',
                        'batch_number'    => $batchNumber,
                        'expired_date'    => $expiredDate,
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('reports.show-print-batch')
                             ->with('success', "Batch berhasil diproses (Kode: F{$codeNumber}) untuk tanggal {$prodDate->format('d/m/Y')}.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Kesalahan proses: ' . $e->getMessage());
        }
    }

    /**
     * Halaman 2: Tampil Data Processed (Dengan Filter Tanggal & Order Number)
     */
    public function showPrintBatch(Request $request)
    {
        $query = BatchOrder::where('status', 'Processed');

        // Filter berdasarkan Date Production
        if ($request->filled('date_production')) {
            $query->whereDate('date_production', $request->date_production);
        }

        // Filter berdasarkan Order Number
        if ($request->filled('order_number')) {
            $query->where('order_number', 'LIKE', '%' . $request->order_number . '%');
        }

        // Gunakan withQueryString() agar filter tetap aktif saat pindah halaman pagination
        $reports = $query->orderBy('updated_at', 'desc')
                         ->orderBy('batch_number', 'asc')
                         ->paginate(50)
                         ->withQueryString();

        return view('reports.print-batch', compact('reports'));
    }

    /**
     * Aksi Tombol: Print Selected
     */
    public function printBatchAction(Request $request)
    {
        $request->validate(['order_ids' => 'required|array|min:1']);
        
        $selectedOrders = BatchOrder::whereIn('id', $request->input('order_ids'))
                                    ->orderBy('batch_number', 'asc')
                                    ->get();
                                    
        return view('reports.print-barcode', compact('selectedOrders'));
    }
}