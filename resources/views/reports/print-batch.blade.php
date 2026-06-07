@extends('layouts.app')

@section('title', 'Printing Process Order Batch')
@section('header', 'Printing Process Order Batch')

@section('content')
<div class="bg-white p-6 rounded-2xl shadow border border-slate-200 mb-6">
    <form action="{{ route('reports.show-print-batch') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
        
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Filter by Production Date</label>
            <input type="date" 
                   name="date_production" 
                   value="{{ request('date_production') }}" 
                   class="w-full rounded-xl border border-slate-300 px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Filter by Order Number</label>
            <input type="text" 
                   name="order_number" 
                   value="{{ request('order_number') }}" 
                   placeholder="Masukkan nomor order..."
                   class="w-full rounded-xl border border-slate-300 px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div class="flex gap-2">
            <button type="submit" class="px-6 py-2 bg-slate-800 text-white rounded-xl hover:bg-slate-900 transition">Filter</button>
            <a href="{{ route('reports.show-print-batch') }}" class="px-6 py-2 bg-slate-200 text-slate-700 rounded-xl hover:bg-slate-300 transition">Clear</a>
        </div>
    </form>
</div>

<form action="{{ route('reports.print-batch') }}" method="POST" x-data="{ selectedOrders: [] }" class="space-y-6">
    @csrf

    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Printing Process Order Batch</h2>
            <p class="text-sm text-slate-500">Display and Print Processed Batch Production</p>
        </div>
        
        <div class="flex items-center gap-3">
            <button type="submit" 
                    x-show="selectedOrders.length > 0" 
                    x-cloak
                    x-transition
                    class="flex items-center gap-2 px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Print Selected (<span x-text="selectedOrders.length"></span>)
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="px-4 py-3 rounded-xl bg-green-100 border border-green-200 text-green-700">{{ session('success') }}</div>
    @endif
    
    @if(session('error'))
        <div class="px-4 py-3 rounded-xl bg-red-100 border border-red-200 text-red-700">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-2xl shadow border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm whitespace-nowrap">
                <thead class="bg-slate-800 text-white">
                    <tr>
                        <th class="px-4 py-3 text-center w-10">
                            <input type="checkbox" class="rounded border-slate-500 bg-slate-700 text-blue-500 focus:ring-blue-500 cursor-pointer"
                                   @change="selectedOrders = $event.target.checked ? Array.from(document.querySelectorAll('.order-cb')).map(el => el.value) : []">
                        </th>
                        <th class="px-4 py-3 text-left font-medium">Order</th>
                        <th class="px-4 py-3 text-left font-medium">Material</th>
                        <th class="px-4 py-3 text-left font-medium">Plant</th>
                        <th class="px-4 py-3 text-left font-medium">Product</th>
                        <th class="px-4 py-3 text-left font-medium">Batch </th>
                        <th class="px-4 py-3 text-left font-medium">Date Production</th>
                        <th class="px-4 py-3 text-left font-medium">Expired Date</th>
                        <th class="px-4 py-3 text-left font-medium">UOM</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($reports as $row)
                    <tr class="hover:bg-slate-50 transition cursor-pointer" 
                        :class="selectedOrders.includes('{{ $row->id }}') ? 'bg-blue-50/50' : ''">
                        
                        <td class="px-4 py-3 text-center">
                            <input type="checkbox" name="order_ids[]" value="{{ $row->id }}" x-model="selectedOrders" 
                                   class="order-cb rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                        </td>
                        
                        <td class="px-4 py-3 font-semibold text-blue-600">{{ $row->order_number }}</td>
                        <td class="px-4 py-3 text-slate-800 font-medium">{{ $row->material }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $row->plant }}</td>
                        <td class="px-4 py-3 text-slate-800">{{ $row->product ?? $row->description }}</td>
                        <td class="px-4 py-3 text-slate-800 font-semibold">{{ $row->batch_number }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ \Carbon\Carbon::parse($row->date_production)->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ \Carbon\Carbon::parse($row->expired_date)->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $row->uom }}</td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-slate-500">Tidak ada data ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($reports->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $reports->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</form>
@endsection