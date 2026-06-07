@extends('layouts.app')

@section('title', 'Good Receipt Detail')
@section('header', 'Good Receipt Detail')

@section('content')
<div class="space-y-6">
    <a href="{{ route('good-receipt.index') }}" class="inline-flex items-center text-slate-500 hover:text-slate-800 transition font-medium">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Back to Good Movement
    </a>

    <div class="bg-white rounded-2xl shadow border border-slate-200 overflow-hidden">
        <div class="bg-slate-800 text-white px-6 py-4">
            <h2 class="font-semibold text-lg">Good Receipt Detail: {{ $receipt->gr_number }}</h2>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div>
                    <label class="text-xs font-semibold text-slate-500">Order Reference</label>
                    <p class="font-medium">{{ $receipt->order_reference }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-500">Production Date</label>
                    <p>{{ $receipt->production_date ? date('d/m/Y', strtotime($receipt->production_date)) : '-' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-500">Posting Date</label>
                    <p>{{ $receipt->posting_date ? date('d/m/Y', strtotime($receipt->posting_date)) : '-' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-500">Material Document</label>
                    <p>{{ $receipt->material_document ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-500">Vehicle</label>
                    <p>{{ $receipt->vehicle_code ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-500">License Plate</label>
                    <p>{{ $receipt->license_plate ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-500">Warehouse</label>
                    <p>{{ $receipt->warehouse ?? '-' }}</p>
                </div>
            </div>
            
            <h3 class="font-semibold text-lg mb-3">Items</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="px-4 py-2 text-left">Material Name</th>
                            <th class="px-4 py-2 text-left">Batch</th>
                            <th class="px-4 py-2 text-right">Quantity</th>
                            <th class="px-4 py-2 text-left">Location</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalQty = 0; @endphp
                        @foreach($receipt->items as $item)
                        @php $totalQty += $item->qty; @endphp
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $item->material_name }}</td>
                            <td class="px-4 py-2">{{ $item->batch ?? '-' }}</td>
                            <td class="px-4 py-2 text-right font-bold">{{ number_format($item->qty, 2) }}</td>
                            <td class="px-4 py-2">{{ $item->location ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-50 border-t-2 border-slate-200">
                        <tr>
                            <td colspan="2" class="px-4 py-3 text-right font-bold text-slate-800 uppercase text-sm">
                                TOTAL RECEIVE QUANTITY
                            </td>
                            <td class="px-4 py-3 font-bold text-slate-900 text-right text-lg">
                                {{ number_format($totalQty, 2) }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection