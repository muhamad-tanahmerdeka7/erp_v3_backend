@extends('layouts.app')

@section('title', 'Purchase Order')
@section('header', 'Purchase Order')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Purchase Order</h2>
            <p class="text-sm text-slate-500">List of all Purchase Orders</p>
        </div>
        <a href="{{ route('purchase-order.create') }}" class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-sm flex items-center gap-2">
            Create PO
        </a>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow border border-slate-200">
        <form action="{{ route('purchase-order.index') }}" method="GET" class="flex items-end gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-slate-700 mb-2">Filter by PPIC Number</label>
                <input type="text" name="ppic_number" value="{{ request('ppic_number') }}" 
                       placeholder="Search by PPIC..." 
                       class="w-full rounded-xl border border-slate-300 px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-6 py-2 bg-slate-800 text-white rounded-xl hover:bg-slate-900">Filter</button>
                <a href="{{ route('purchase-order.index') }}" class="px-6 py-2 bg-slate-200 text-slate-700 rounded-xl hover:bg-slate-300">Clear</a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm whitespace-nowrap">
                <thead class="bg-slate-800 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">PPIC</th> 

                        <th class="px-4 py-3 text-left">Order</th>
                        
                        <th class="px-4 py-3 text-left">Material</th>
                        <th class="px-4 py-3 text-left">Plant</th>
                        <th class="px-4 py-3 text-left">Product</th>
                        <th class="px-4 py-3 text-right">In Coming</th>
                        <th class="px-4 py-3 text-left">UoM</th>
                        <th class="px-4 py-3 text-left">Date Production</th>
                        <th class="px-4 py-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $order->ppic_number }}</td> 
                            <td class="px-4 py-3 font-semibold text-blue-600">{{ $order->order_number }}</td>
                          
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $order->material }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $order->plant }}</td>
                            <td class="px-4 py-3 text-slate-800">{{ $order->product }}</td>
                            <td class="px-4 py-3 text-right font-medium"> {{ number_format($order->in_coming, 3, ',', '.') }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $order->uom }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ \Carbon\Carbon::parse($order->date_production)->format('Y-m-d') }}</td>
                            <td class="px-4 py-3 text-center">
                                <form action="{{ route('purchase-order.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Delete this order?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700 font-medium">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="px-4 py-8 text-center text-slate-500">No Purchase Orders found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection