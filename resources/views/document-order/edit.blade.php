@extends('layouts.app')

@section('title', 'Edit Document Order')
@section('header', 'Edit Document Order')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Edit Order: {{ $documentOrder->order }}</h2>
            <p class="text-sm text-slate-500 mt-1">Update information for the document order</p>
        </div>
        <a href="{{ route('document-order.index') }}" class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-xl font-medium transition">
            &larr; Cancel
        </a>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow border border-slate-200">
        <form action="{{ route('document-order.update', $documentOrder->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Production Date --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Production Date</label>
                    <input type="date" name="production_date" value="{{ old('production_date', $documentOrder->production_date) }}" 
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 @error('production_date') border-red-500 @enderror">
                    @error('production_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- GR Order --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">GR Order Number</label>
                    <input type="text" name="gr_order" value="{{ old('gr_order', $documentOrder->order) }}" 
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 @error('gr_order') border-red-500 @enderror">
                    @error('gr_order')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Material --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Material</label>
                    <input type="text" name="material" value="{{ old('material', $documentOrder->material) }}" 
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 @error('material') border-red-500 @enderror">
                    @error('material')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Product --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Product</label>
                    <input type="text" name="product" value="{{ old('product', $documentOrder->product) }}" 
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 @error('product') border-red-500 @enderror">
                    @error('product')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- In Coming --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">In Coming Quantity</label>
                    <input type="number" step="0.001" name="in_coming" value="{{ old('in_coming', $documentOrder->in_coming) }}" 
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 @error('in_coming') border-red-500 @enderror">
                    @error('in_coming')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium transition shadow-lg shadow-blue-200">
                    Update Document Order
                </button>
            </div>
        </form>
    </div>
</div>
@endsection