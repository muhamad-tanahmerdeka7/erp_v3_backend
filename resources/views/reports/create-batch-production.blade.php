@extends('layouts.app')

@section('title', 'Report Create Batch Production Order')
@section('header', 'Report Create Batch Production Order')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-2xl shadow border border-slate-200">
        <form action="{{ route('reports.create-batch-production') }}" method="GET" class="flex items-end gap-4" id="dateFilterForm">
            <div class="flex-1">
                <label class="block text-sm font-medium text-slate-700 mb-2">Filter by Production Date</label>
                <input type="date" name="date_production" id="productionDateInput" value="{{ request('date_production') }}" 
                       class="w-full rounded-xl border border-slate-300 px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="flex gap-2">
                <button type="submit" id="submitFilterButton" class="px-6 py-2 bg-slate-800 text-white rounded-xl hover:bg-slate-900 transition">Filter</button>
                <a href="{{ route('reports.create-batch-production') }}" class="px-6 py-2 bg-slate-200 text-slate-700 rounded-xl hover:bg-slate-300 transition">Clear</a>
            </div>
        </form>
    </div>

    <form action="{{ route('reports.process-batch') }}" method="POST" x-data="{ selectedOrders: [] }" class="space-y-6">
        @csrf

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Batch Production Order</h2>
                <p class="text-sm text-slate-500">Report Create & Display Batch Production</p>
            </div>
            
            <div class="flex items-center gap-3">
                <button type="submit" 
                        x-show="selectedOrders.length > 0" 
                        x-cloak
                        x-transition
                        class="flex items-center gap-2 px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-sm transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    Process Batch (<span x-text="selectedOrders.length"></span>)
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
                            <th class="px-4 py-3 text-right font-medium">Quantity</th>
                            <th class="px-4 py-3 text-left font-medium">Unit of Measure</th>
                            <th class="px-4 py-3 text-left font-medium">Date Production</th>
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
                            <td class="px-4 py-3 text-slate-800">{{ $row->product }}</td>
                            <td class="px-4 py-3 text-right font-medium">{{ number_format($row->quantity, 3, ',', '.') }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $row->uom }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ \Carbon\Carbon::parse($row->date_production)->format('Y-m-d') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-slate-500">Tidak ada data Batch Production Order ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($reports->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </form>
</div>

<script>
    const input = document.getElementById('productionDateInput');
    const button = document.getElementById('submitFilterButton');

    // Auto-submit saat tanggal berubah
    input.addEventListener('change', () => { button.click(); });

    // Auto-submit saat tekan Enter
    input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            button.click();
        }
    });
</script>
@endsection