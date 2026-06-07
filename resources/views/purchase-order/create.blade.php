@extends('layouts.app')

@section('title', 'Create Purchase Order')
@section('header', 'Create Purchase Order')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    
    <a href="{{ route('purchase-order.index') }}" class="inline-flex items-center text-slate-500 hover:text-slate-800 transition font-medium">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Back to Purchase Order
    </a>

    @if ($errors->any())
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('purchase-order.store') }}" method="POST">
        @csrf
        <div class="bg-white rounded-2xl shadow border border-slate-200">
            <div class="bg-slate-800 text-white px-6 py-4 rounded-t-2xl">
                <h2 class="font-semibold">Purchase Order Entry</h2>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    
                    <div>
                        <label class="text-sm font-medium">Order Number</label>
                        <input type="text" name="order_number" value="{{ old('order_number') }}" placeholder="e.g. PO-10001" required 
                               class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Material</label>
                        <input type="text" name="material" value="{{ old('material') }}" placeholder="e.g. M-001" required 
                               class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Plant</label>
                        <input type="text" name="plant" value="{{ old('plant', 'B001') }}" placeholder="e.g. B001" required 
                               class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="lg:col-span-2">
                        <label class="text-sm font-medium">Product</label>
                        <input type="text" name="product" value="{{ old('product') }}" placeholder="Product description" required 
                               class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Date Production</label>
                        <input type="date" id="date_production" name="date_production" value="{{ old('date_production') }}" required 
                               class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="text-sm font-medium">PPIC Number</label>
                        <input type="text" id="ppic_display" readonly placeholder="Auto-generated"
                               class="w-full mt-2 rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 text-slate-500 cursor-not-allowed">
                    </div>

                    <div>
                        <label class="text-sm font-medium">In Coming Quantity</label>
                        <input type="number" step="0.001" name="in_coming" value="{{ old('in_coming') }}" 
                               placeholder="0.000" required 
                               class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Unit of Measure</label>
                        <select name="uom" required class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select UoM</option>
                            <option value="KG" {{ old('uom') == 'KG' ? 'selected' : '' }}>Kilogram (KG)</option>
                            <option value="PAC" {{ old('uom') == 'PAC' ? 'selected' : '' }}>Pack (PAC)</option>
                            <option value="BOX" {{ old('uom') == 'BOX' ? 'selected' : '' }}>Box (BOX)</option>
                            <option value="PCS" {{ old('uom') == 'PCS' ? 'selected' : '' }}>Pieces (PCS)</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-3 pt-4 border-t border-slate-100 justify-end">
                    <a href="{{ route('purchase-order.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-800 px-6 py-3 rounded-xl font-medium transition">Cancel</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-medium shadow-sm transition">Save Order</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.getElementById('date_production').addEventListener('change', function() {
        const dateValue = this.value;
        if(dateValue) {
            const date = new Date(dateValue);
            const yyyy = date.getFullYear();
            const mm = String(date.getMonth() + 1).padStart(2, '0');
            const dd = String(date.getDate()).padStart(2, '0');
            document.getElementById('ppic_display').value = '5000' + yyyy + mm + dd;
        }
    });
</script>
@endsection