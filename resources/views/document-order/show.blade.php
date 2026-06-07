@extends('layouts.app')

@section('title', 'Detail Document Order')
@section('header', 'Document Order Details')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Detail Order: {{ $documentOrder->order }}</h2>
            <p class="text-sm text-slate-500 mt-1">Viewing information for specific document order</p>
        </div>
        <a href="{{ route('document-order.index') }}" class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-xl font-medium transition">
            &larr; Back to List
        </a>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow border border-slate-200">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase">Production Date</label>
                    <p class="text-slate-800 font-medium text-lg">{{ date('d/m/Y', strtotime($documentOrder->production_date)) }}</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase">Order Number</label>
                    <p class="text-blue-600 font-bold text-lg">{{ $documentOrder->order }}</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase">Material</label>
                    <p class="text-slate-800 font-medium text-lg">{{ $documentOrder->material }}</p>
                </div>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase">Product</label>
                    <p class="text-slate-800 font-medium text-lg">{{ $documentOrder->product }}</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase">In Coming Qty</label>
                    <p class="text-slate-800 font-medium text-lg">{{ number_format($documentOrder->in_coming, 3, ',', '.') }}</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase">Total Qty</label>
                    <p class="text-slate-800 font-bold text-lg">{{ number_format($documentOrder->total_qty, 3, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-100 flex gap-3">
            <a href="{{ route('document-order.edit', $documentOrder->id) }}" class="px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-xl font-medium transition">
                Edit Record
            </a>
            <form action="{{ route('document-order.destroy', $documentOrder->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl font-medium transition">
                    Delete Record
                </button>
            </form>
        </div>
    </div>
</div>
@endsection