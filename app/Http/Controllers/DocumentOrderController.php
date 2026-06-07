<?php

namespace App\Http\Controllers;

use App\Models\DocumentOrder;
use Illuminate\Http\Request;

class DocumentOrderController extends Controller
{
    /**
     * Display a listing of Document Orders
     */
    public function index(Request $request)
    {
        $query = DocumentOrder::query();

        // Filter berdasarkan tanggal produksi
        if ($request->filled('production_date')) {
            $query->whereDate('production_date', $request->production_date);
        }

        // Hitung Grand Total (menggunakan clone agar query utama tidak rusak saat dipaginasi)
        $grandTotal = (clone $query)->sum('total_qty');

        // Pagination
        $orders = $query
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        return view('document-order.index', compact(
            'orders',
            'grandTotal'
        ));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('document-order.create');
    }

    /**
     * Store new document order
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'production_date' => 'required|date',
            'gr_order'        => 'required|string|max:255|unique:document_orders,order',
            'material'        => 'required|string|max:255',
            'product'         => 'required|string|max:255',
            'in_coming'       => 'required|numeric|min:0',
        ]);

        DocumentOrder::create([
            'production_date' => $validated['production_date'],
            'order'           => $validated['gr_order'],
            'material'        => $validated['material'],
            'product'         => $validated['product'],
            'in_coming'       => $validated['in_coming'],
            'total_qty'       => 0,
        ]);

        return redirect()
            ->route('document-order.index')
            ->with('success', 'Document Order berhasil dibuat.');
    }

    /**
     * Show single document order
     */
    public function show(DocumentOrder $documentOrder)
    {
        return view('document-order.show', compact('documentOrder'));
    }

    /**
     * Show edit form
     */
    public function edit(DocumentOrder $documentOrder)
    {
        return view('document-order.edit', compact('documentOrder'));
    }

    /**
     * Update document order
     */
    public function update(Request $request, DocumentOrder $documentOrder)
    {
        $validated = $request->validate([
            'production_date' => 'required|date',
            'gr_order'        => 'required|string|max:255|unique:document_orders,order,' . $documentOrder->id,
            'material'        => 'required|string|max:255',
            'product'         => 'required|string|max:255',
            'in_coming'       => 'required|numeric|min:0',
        ]);

        $documentOrder->update([
            'production_date' => $validated['production_date'],
            'order'           => $validated['gr_order'],
            'material'        => $validated['material'],
            'product'         => $validated['product'],
            'in_coming'       => $validated['in_coming'],
        ]);

        return redirect()
            ->route('document-order.index')
            ->with('success', 'Document Order berhasil diperbarui.');
    }

    /**
     * API search untuk Good Receipt
     * DIPERBAIKI: Menggunakan Request $request untuk mendukung query parameter
     */
    public function search(Request $request)
    {
        // Ambil parameter 'order' dari query string
        $orderNumber = $request->get('order');
        
        if (!$orderNumber) {
            return response()->json([
                'success' => false,
                'message' => 'Order number is required'
            ], 400);
        }
        
        // Cari berdasarkan kolom 'order' (bisa partial match dengan LIKE)
        $doc = DocumentOrder::where('order', 'like', "%{$orderNumber}%")->first();

        if (!$doc) {
            return response()->json([
                'success' => false,
                'message' => 'Order tidak ditemukan'
            ], 404);
        }

        // Kembalikan data dalam format yang mudah digunakan oleh frontend
        return response()->json([
            'success' => true,
            'order' => $doc->order,
            'product' => $doc->product,        // Field product untuk auto-fill
            'material' => $doc->material,
            'production_date' => $doc->production_date,
            'total_qty' => $doc->total_qty,
            'in_coming' => $doc->in_coming
        ]);
    }

    /**
     * Alternative search method dengan route parameter (tetap dipertahankan untuk kompatibilitas)
     * Contoh penggunaan: /document-order/search/PO-001
     */
    public function searchByParam($order)
    {
        $doc = DocumentOrder::where('order', $order)->first();

        if (!$doc) {
            return response()->json([
                'success' => false,
                'message' => 'Order tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'order' => $doc->order,
            'product' => $doc->product,
            'material' => $doc->material,
            'production_date' => $doc->production_date,
            'total_qty' => $doc->total_qty,
            'in_coming' => $doc->in_coming
        ]);
    }

    /**
     * Delete document order
     */
    public function destroy(DocumentOrder $documentOrder)
    {
        $documentOrder->delete();

        return redirect()
            ->route('document-order.index')
            ->with('success', 'Document Order berhasil dihapus.');
    }
}