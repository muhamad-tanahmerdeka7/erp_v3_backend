@extends('layouts.app')

@section('title', 'Document Order List')
@section('header', 'Document Order List')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Document Orders</h2>
            <p class="text-sm text-slate-500 mt-1">Manage and track all document orders</p>
        </div>
        <a href="{{ route('document-order.create') }}" class="inline-flex items-center px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition shadow-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            + Create Document Order
        </a>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow border border-slate-200">
        <form action="{{ route('document-order.index') }}" method="GET" class="flex flex-wrap gap-4 items-end" id="dateFilterForm">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Filter by Production Date</label>
                <input type="date" name="production_date" id="productionDateInput" value="{{ request('production_date') }}" 
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
            </div>
            <div class="flex gap-2">
                <button type="submit" id="submitFilterButton" class="px-6 py-2.5 bg-slate-800 text-white rounded-xl hover:bg-slate-900 transition font-medium">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    Filter
                </button>
                <a href="{{ route('document-order.index') }}" class="px-6 py-2.5 bg-slate-200 text-slate-700 rounded-xl hover:bg-slate-300 transition font-medium">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow border border-slate-200 overflow-hidden">
        <div class="bg-slate-800 px-6 py-4 flex items-center justify-between">
            <h3 class="text-white font-semibold">Document Order List</h3>
            <div class="text-sm text-slate-300">
                Total Records : <span class="font-semibold">{{ $orders->total() }}</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-100 text-slate-700 uppercase text-xs font-bold">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Order Number</th>
                        <th class="px-4 py-3 text-left">Production Date</th>
                        <th class="px-4 py-3 text-left">Material</th>
                        <th class="px-4 py-3 text-left">Product</th>
                        <th class="px-4 py-3 text-left">In Coming</th>
                        <th class="px-4 py-3 text-right">Total Qty</th>
                        <th class="px-4 py-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($orders as $index => $order)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3 text-slate-600">{{ $orders->firstItem() + $index }}</td>
                            <td class="px-4 py-3 font-semibold text-blue-600">{{ $order->order }}</td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ $order->production_date ? date('d/m/Y', strtotime($order->production_date)) : '-' }}
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $order->material }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $order->product }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 bg-slate-100 border border-slate-200 rounded text-xs font-mono font-semibold text-slate-700">
                                    {{ $order->in_coming }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-bold text-slate-800 text-right">
                                {{ number_format($order->total_qty, 3, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('document-order.show', $order->id) }}" class="text-blue-600 hover:text-blue-900 transition-colors" title="View">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    </a>
                                    <a href="{{ route('document-order.edit', $order->id) }}" class="text-green-600 hover:text-green-900 transition-colors" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </a>
                                    <form action="{{ route('document-order.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 transition-colors" title="Delete">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-slate-500">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <span>No document orders found</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($orders->total() > 0)
                <tfoot class="bg-slate-50 border-t-2 border-slate-200">
                    <tr>
                        <td colspan="6" class="px-4 py-4 text-right font-bold text-slate-800 uppercase text-sm">GRAND TOTAL</td>
                        <td class="px-4 py-4 font-bold text-slate-900 text-right text-lg">{{ number_format($grandTotal, 3, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
        
        @if($orders->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">{{ $orders->links() }}</div>
        @endif
    </div>
</div>

<script>
(function() {
    'use strict';
    const form = document.getElementById('dateFilterForm');
    const dateInput = document.getElementById('productionDateInput');
    const submitButton = document.getElementById('submitFilterButton');
    
    function submitForm() { if (form) form.submit(); }
    
    if (dateInput) {
        dateInput.addEventListener('change', submitForm);
        dateInput.addEventListener('keypress', function(e) { if (e.key === 'Enter') { e.preventDefault(); submitForm(); } });
    }
    
    if (submitButton) {
        form.addEventListener('submit', function() {
            submitButton.disabled = true;
            submitButton.innerHTML = `<svg class="animate-spin w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Loading...`;
        });
    }
})();
</script>
@endsection