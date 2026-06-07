@extends('layouts.app')

@section('title', 'Create Document Order')
@section('header', 'Create Document Order')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    @if ($errors->any())
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('document-order.store') }}" method="POST">
        @csrf
        <div class="bg-white rounded-2xl shadow border border-slate-200">
            <div class="bg-slate-800 text-white px-6 py-4 rounded-t-2xl">
                <h2 class="font-semibold">Document Order Entry</h2>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    
                    <div>
                        <label class="text-sm font-medium">Order (Manual Input)</label>
                        <input type="text" name="gr_order" value="{{ old('order') }}" placeholder="e.g. 1000999402" required 
                               class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Material</label>
                        <input type="text" name="material" value="{{ old('material') }}" placeholder="e.g. B-00318" required 
                               class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Date Production</label>
                        <input type="date" name="production_date" value="{{ old('production_date') }}" required 
                               class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Product Name</label>
                        <input type="text" name="product" value="{{ old('product') }}" placeholder="e.g. Semen" required 
                               class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3">
                    </div>

                    <div>
                        <label class="text-sm font-medium">In Coming</label>
                        <input type="text" name="in_coming" value="{{ old('in_coming') }}" placeholder="e.g. INC-001" required 
                               class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3">
                    </div>

                    {{-- <div>
                        <label class="text-sm font-medium">Total Qty</label>
                        <input type="number" step="0.01" name="total_qty" value="{{ old('total_qty') }}" placeholder="0" required 
                               class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3">
                    </div> --}}
                    
                </div>

                <div class="flex gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('document-order.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-800 px-6 py-3 rounded-xl">Cancel</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">Save Document</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection