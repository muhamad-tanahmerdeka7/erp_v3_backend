@extends('layouts.app')

@section('title', 'Create Good Receipt')
@section('header', 'Create Good Receipt')

@section('content')
<div x-data="receiptForm()" class="space-y-6 max-w-7xl mx-auto">

    <a href="{{ route('good-receipt.index') }}" class="inline-flex items-center text-slate-500 hover:text-slate-800 transition font-medium">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Back to Good Movement
    </a>

    @if ($errors->any())
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200">
            <ul class="list-disc pl-5">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('good-receipt.store') }}" method="POST">
        @csrf
        <div class="bg-white rounded-2xl shadow border border-slate-200 overflow-hidden">
            <div class="bg-slate-800 text-white px-6 py-4">
                <h2 class="font-semibold text-lg">Goods Receipt Entry</h2>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">Ref Order Number</label>
                        <input type="text" name="order_reference" x-model="orderRef" @input.debounce.500ms="fetchOrder()" 
                               class="w-full mt-1 rounded-xl border border-slate-300 px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500" required>
                        <div x-show="loading" class="text-xs text-blue-500 mt-1 flex items-center gap-1">
                            <svg class="animate-spin w-3 h-3" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Searching order...
                        </div>
                        <div x-show="notFound" class="text-xs text-red-500 mt-1">Order number not found</div>
                        <div x-show="orderFound" class="text-xs text-green-500 mt-1">✓ Order found: <span x-text="foundProduct"></span></div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">GR Order Number</label>
                        <input type="text" name="gr_number" value="{{ $grNumber }}" readonly 
                               class="w-full mt-1 rounded-xl border border-slate-300 bg-slate-50 px-4 py-2 text-sm font-mono font-bold">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">Production Date</label>
                        <input type="date" name="production_date" x-model="productionDate" 
                               class="w-full mt-1 rounded-xl border border-slate-300 px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">Posting Date</label>
                        <input type="date" name="posting_date" x-model="postingDate" 
                               class="w-full mt-1 rounded-xl border border-slate-300 px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">Material Document</label>
                        <input type="text" name="material_document" class="w-full mt-1 rounded-xl border border-slate-300 px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">Vehicle Code</label>
                        <input type="text" name="vehicle_code" class="w-full mt-1 rounded-xl border border-slate-300 px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">License Plate</label>
                        <input type="text" name="license_plate" class="w-full mt-1 rounded-xl border border-slate-300 px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">Warehouse</label>
                        <input type="text" name="warehouse" class="w-full mt-1 rounded-xl border border-slate-300 px-4 py-2 text-sm">
                    </div>
                </div>

                <div class="border rounded-2xl overflow-hidden shadow-sm">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-100 text-slate-700 uppercase text-xs font-bold">
                            <tr>
                                <th class="p-3 text-left">Product Name</th>
                                <th class="p-3 text-left w-40">Batch Number</th>
                                <th class="p-3 text-left w-32">Quantity</th>
                                <th class="p-3 text-left w-40">Location</th>
                                <th class="p-3 text-center w-20">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <template x-for="(item, index) in items" :key="index">
                                <tr>
                                    <td class="p-2">
                                        <input type="text" :name="'items['+index+'][material_name]'" x-model="item.material_name" 
                                               class="w-full border rounded-lg px-2 py-1 focus:ring-2 focus:ring-blue-300" required>
                                    </td>
                                    <td class="p-2">
                                        <input type="text" :name="'items['+index+'][batch]'" x-model="item.batch" 
                                               placeholder="00F000" class="w-full border rounded-lg px-2 py-1 font-mono text-xs">
                                    </td>
                                    <td class="p-2">
                                        <input type="number" step="0.001" :name="'items['+index+'][qty]'" x-model="item.qty" 
                                               class="w-full border rounded-lg px-2 py-1" required>
                                    </td>
                                    <td class="p-2">
                                        <input type="text" :name="'items['+index+'][location]'" x-model="item.location" 
                                               class="w-full border rounded-lg px-2 py-1">
                                    </td>
                                    <td class="p-2 text-center">
                                        <button type="button" @click="removeItem(index)" class="text-red-500 hover:text-red-700 font-bold transition">✕</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div class="flex gap-3">
                    <button type="button" @click="addSingleItem()" class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded-xl text-sm transition font-medium">
                        + Add 1 Batch
                    </button>
                    <button type="button" @click="addTenItems()" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-xl text-sm transition font-medium">
                        + Add 10 Batches
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-2 rounded-xl text-sm transition font-bold shadow-lg ml-auto">
                        Save Good Receipt
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function receiptForm() {
    return {
        orderRef: '',
        loading: false,
        notFound: false,
        orderFound: false,
        foundProduct: '',
        productionDate: '',
        postingDate: '',
        items: [{ material_name: '', batch: '', qty: '', location: '' }],
        
        async fetchOrder() {
            // Reset status
            this.notFound = false;
            this.orderFound = false;
            this.foundProduct = '';
            
            // Minimum 2 characters to search
            if (!this.orderRef || this.orderRef.length < 2) {
                return;
            }
            
            this.loading = true;
            
            try {
                // PERBAIKAN: Gunakan route dari DocumentOrderController dengan query parameter
                let response = await fetch(`{{ route("document-order.search") }}?order=${encodeURIComponent(this.orderRef)}`);
                
                if (!response.ok) {
                    if (response.status === 404) {
                        this.notFound = true;
                        // Clear product names when not found
                        this.items.forEach(item => {
                            item.material_name = '';
                        });
                    }
                    throw new Error('Order not found');
                }
                
                let result = await response.json();
                
                // PERBAIKAN: Sesuaikan dengan struktur response dari DocumentOrderController
                // Response memiliki format: { success: true, order: '...', product: '...', ... }
                if (result && result.success === true && result.product) {
                    // Update ALL existing items with the product name
                    this.items.forEach(item => {
                        item.material_name = result.product;
                    });
                    
                    // Set production date if available
                    if (result.production_date) {
                        this.productionDate = result.production_date;
                    }
                    
                    this.orderFound = true;
                    this.foundProduct = result.product;
                    this.notFound = false;
                } else if (result && result.product) {
                    // Alternative response structure (tanpa wrapper success)
                    this.items.forEach(item => {
                        item.material_name = result.product;
                    });
                    
                    if (result.production_date) {
                        this.productionDate = result.production_date;
                    }
                    
                    this.orderFound = true;
                    this.foundProduct = result.product;
                    this.notFound = false;
                } else {
                    this.notFound = true;
                    this.items.forEach(item => {
                        item.material_name = '';
                    });
                }
                
            } catch (e) {
                console.warn("Error fetching order:", e);
                this.notFound = true;
                this.orderFound = false;
                this.items.forEach(item => {
                    item.material_name = '';
                });
            } finally {
                this.loading = false;
            }
        },

        addSingleItem() { 
            let currentProduct = this.items.length > 0 ? this.items[0].material_name : '';
            this.items.push({ 
                material_name: currentProduct, 
                batch: '', 
                qty: '', 
                location: '' 
            }); 
        },

        addTenItems() { 
            let currentProduct = this.items.length > 0 ? this.items[0].material_name : '';
            for (let i = 0; i < 10; i++) {
                this.items.push({ 
                    material_name: currentProduct, 
                    batch: '', 
                    qty: '', 
                    location: '' 
                }); 
            }
        },
        
        removeItem(index) { 
            if(this.items.length > 1) {
                this.items.splice(index, 1);
            } else {
                alert("Minimal harus ada satu item.");
            }
        }
    }
}
</script>
@endsection