@extends('layouts.app')

@section('title', 'Document Good Movement')
@section('header', 'Document Good Movement')

@section('content')

<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Document Good Movement</h2>
            <p class="text-sm text-slate-500">List of warehouse goods movement documents</p>
        </div>
        <div class="flex gap-3">
            <button type="button" onclick="openProductModal()" 
               class="inline-flex items-center px-5 py-3 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium transition shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 6v12M16 6v12"></path>
                </svg>
                Item Product Full
            </button>
            
            <button type="button" onclick="previewPDFAll()" 
               class="inline-flex items-center px-5 py-3 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-sm font-medium transition shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                Preview PDF All
            </button>
            
            <a href="{{ route('good-receipt.export-pdf', request()->query()) }}" 
               class="inline-flex items-center px-5 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-medium transition shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Download PDF All
            </a>
            
            <a href="{{ route('good-receipt.create') }}" class="inline-flex items-center px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Create Good Receipt
            </a>
        </div>
    </div>

    <!-- Modal Item Product Full -->
    <div id="productModal" class="fixed inset-0 z-50 hidden overflow-y-auto" style="background-color: rgba(0,0,0,0.8);">
        <div class="relative w-full max-w-7xl mx-auto my-8">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-purple-600 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-white font-semibold text-lg">Item Product Full Details</h3>
                    <button onclick="closeProductModal()" class="text-white hover:text-gray-200 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="p-6 max-h-[70vh] overflow-y-auto">
                    <div class="mb-4 flex justify-between items-center">
                        <div class="text-sm text-slate-500">
                            Showing <span id="totalProductCount">0</span> items
                        </div>
                        <button onclick="exportProductToExcel()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                            </svg>
                            Export to Excel
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm border" id="productFullTable">
                            <thead class="bg-purple-50 text-purple-800 uppercase text-xs font-bold sticky top-0">
                                <tr>
                                    <th class="px-4 py-3 text-left border">No</th>
                                    <th class="px-4 py-3 text-left border">Ref Order</th>
                                    <th class="px-4 py-3 text-left border">GR Order</th>
                                    <th class="px-4 py-3 text-left border">Vehicle Code</th>
                                    <th class="px-4 py-3 text-left border">License Plate</th>
                                    <th class="px-4 py-3 text-left border">Warehouse</th>
                                    <th class="px-4 py-3 text-left border">Product</th>
                                    <th class="px-4 py-3 text-left border">Batch</th>
                                    <th class="px-4 py-3 text-left border">Location</th>
                                    <th class="px-4 py-3 text-right border">Qty</th>
                                    <th class="px-4 py-3 text-left border">Production Date</th>
                                    <th class="px-4 py-3 text-left border">Posting Date</th>
                                </tr>
                            </thead>
                            <tbody id="productFullBody" class="divide-y divide-slate-200">
                                <tr><td colspan="12" class="text-center py-4 text-slate-500">Click "Item Product Full" to load data</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Preview PDF -->
    <div id="pdfModal" class="fixed inset-0 z-50 hidden overflow-y-auto" style="background-color: rgba(0,0,0,0.8);">
        <div class="relative w-full h-full">
            <button onclick="closePDFModal()" class="absolute top-4 right-4 text-white bg-red-600 hover:bg-red-700 rounded-full p-2 z-10 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            
            <div class="absolute top-4 left-4 z-10 flex gap-2">
                <button onclick="downloadPDF()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition shadow-sm">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Download PDF
                </button>
            </div>
            
            <iframe id="pdfIframe" src="" class="w-full h-full border-0"></iframe>
        </div>
    </div>

    <div class="bg-white p-4 rounded-2xl shadow border border-slate-200">
        <form action="{{ route('good-receipt.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">
            <div class="flex flex-col">
                <label class="text-xs font-semibold text-slate-500 mb-1">Filter by Order Reference</label>
                <select name="order_reference" id="orderReferenceSelect" class="rounded-xl border-slate-300 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- All Orders --</option>
                    @foreach($orders as $order)
                        <option value="{{ $order }}" {{ request('order_reference') == $order ? 'selected' : '' }}>
                            {{ $order }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-5 py-2 bg-slate-800 text-white rounded-xl text-sm font-medium hover:bg-slate-900 transition">Filter</button>
            <a href="{{ route('good-receipt.index') }}" class="px-5 py-2 bg-slate-200 text-slate-700 rounded-xl text-sm font-medium hover:bg-slate-300 transition">Reset</a>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow border border-slate-200 overflow-hidden">
        <div class="bg-slate-800 px-6 py-4 flex items-center justify-between">
            <h3 class="text-white font-semibold">Good Movement List</h3>
            <div class="text-sm text-slate-300">
                Total Documents : <span class="font-semibold">{{ method_exists($receipts, 'total') ? $receipts->total() : $receipts->count() }}</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-100 text-slate-700 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 text-left font-bold">No</th>
                        <th class="px-4 py-3 text-left font-bold">Ref Order</th>
                        <th class="px-4 py-3 text-left font-bold">GR Order</th>
                        <th class="px-4 py-3 text-left font-bold">Vehicle Code</th>
                        <th class="px-4 py-3 text-left font-bold">License Plate</th>
                        <th class="px-4 py-3 text-left font-bold">Warehouse</th>
                        <th class="px-4 py-3 text-left font-bold">Product</th>
                        <th class="px-4 py-3 text-left font-bold">Batch</th>
                        <th class="px-4 py-3 text-left font-bold">Location</th>
                        <th class="px-4 py-3 text-left font-bold">Qty</th>
                        <th class="px-4 py-3 text-left font-bold">Production Date</th>
                        <th class="px-4 py-3 text-left font-bold">Posting Date</th>
                        <th class="px-4 py-3 text-center font-bold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @php $grandTotal = 0; @endphp
                    @forelse($receipts as $receiptIndex => $receipt)
                        @foreach($receipt->items as $itemIndex => $item)
                        @php $grandTotal += $item->qty; @endphp
                        <tr class="hover:bg-slate-50 transition">
                            @if($itemIndex === 0)
                                <td class="px-4 py-3 border-r bg-slate-50 font-semibold" rowspan="{{ $receipt->items->count() }}">
                                    {{ method_exists($receipts, 'firstItem') ? $receipts->firstItem() + $receiptIndex : $receiptIndex + 1 }}
                                </td>
                                <td class="px-4 py-3 font-semibold text-blue-600 border-r" rowspan="{{ $receipt->items->count() }}">
                                    {{ $receipt->order_reference ?? '-' }}
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-800 border-r" rowspan="{{ $receipt->items->count() }}">
                                    {{ $receipt->gr_number }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 border-r" rowspan="{{ $receipt->items->count() }}">
                                    {{ $receipt->vehicle_code ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 border-r" rowspan="{{ $receipt->items->count() }}">
                                    {{ $receipt->license_plate ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 border-r" rowspan="{{ $receipt->items->count() }}">
                                    {{ $receipt->warehouse ?? '-' }}
                                </td>
                            @endif
                            
                            <td class="px-4 py-3 text-slate-600">{{ $item->material_name }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 bg-slate-100 border border-slate-200 rounded text-[11px] font-mono font-bold text-slate-700">
                                    {{ $item->batch ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->location ?? '-' }}</td>
                            <td class="px-4 py-3 font-bold text-slate-800">{{ number_format($item->qty, 2) }}</td>
                            
                            @if($itemIndex === 0)
                                <td class="px-4 py-3 text-slate-600 border-r" rowspan="{{ $receipt->items->count() }}">
                                    {{ $receipt->production_date ? date('d/m/Y', strtotime($receipt->production_date)) : '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 border-r" rowspan="{{ $receipt->items->count() }}">
                                    {{ $receipt->posting_date ? date('d/m/Y', strtotime($receipt->posting_date)) : '-' }}
                                </td>
                                <td class="px-4 py-3 text-center align-middle" rowspan="{{ $receipt->items->count() }}">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" onclick="previewPDF({{ $receipt->id }})" 
                                                class="text-orange-500 hover:text-orange-700 transition" title="Preview PDF">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                        
                                        <a href="{{ route('good-receipt.print-pdf', $receipt->id) }}" 
                                           class="text-green-500 hover:text-green-700 transition" title="Download PDF">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                            </svg>
                                        </a>
                                        
                                        <a href="{{ route('good-receipt.show', $receipt->id) }}" 
                                           class="text-blue-500 hover:text-blue-700 transition" title="View Detail">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        
                                        <form action="{{ route('good-receipt.destroy', $receipt->id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Delete this entire document?')"
                                              class="inline">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 transition" title="Delete">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="13" class="px-4 py-10 text-center text-slate-500">
                                No document available
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($grandTotal > 0)
                <tfoot class="bg-slate-50 border-t-2 border-slate-200">
                    <tr>
                        <td colspan="9" class="px-4 py-4 text-right font-bold text-slate-800 uppercase text-xs">
                            Total Receive Quantity
                        </td>
                        <td class="px-4 py-4 font-bold text-slate-900 text-lg" colspan="3">
                            {{ number_format($grandTotal, 2) }}
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
        
        @if(method_exists($receipts, 'links'))
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $receipts->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

{{-- <script>
    let currentPDFUrl = '';
    
    function padNumber(num, length) {
        return num.toString().padStart(length, '0');
    }
    
    function formatDate(dateString) {
        if (!dateString) return '-';
        let date = new Date(dateString);
        if (isNaN(date.getTime())) return '-';
        return padNumber(date.getDate(), 2) + '/' + padNumber(date.getMonth() + 1, 2) + '/' + date.getFullYear();
    }
    
    function formatNumber(num) {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(num);
    }
    
    function escapeHtml(text) {
        if (!text && text !== 0) return '';
        const div = document.createElement('div');
        div.textContent = text.toString();
        return div.innerHTML;
    }
    
    function generateSequentialBatch(originalBatch, sequenceNumber) {
        if (!originalBatch || originalBatch === '-' || originalBatch === '') {
            return padNumber(sequenceNumber, 2);
        }
        
        // Cari huruf dan angka dari batch (contoh: 06F152 -> F152)
        let match = originalBatch.match(/[A-Za-z]+(\d+)$/);
        if (match) {
            let letterPart = originalBatch.match(/[A-Za-z]+/)[0];
            let numberPart = match[1];
            return padNumber(sequenceNumber, 2) + letterPart + numberPart;
        }
        
        return padNumber(sequenceNumber, 2) + '_' + originalBatch;
    }
    
    function openProductModal() {
        const modal = document.getElementById('productModal');
        const tbody = document.getElementById('productFullBody');
        const orderReference = document.getElementById('orderReferenceSelect').value;
        
        if (!modal) {
            console.error('Modal tidak ditemukan!');
            return;
        }
        
        modal.classList.remove('hidden');
        tbody.innerHTML = '<tr><td colspan="12" class="text-center py-4"><div class="inline-flex items-center gap-2"><svg class="animate-spin w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Loading data...</div></td></tr>';
        document.body.style.overflow = 'hidden';
        
        let url = '/good-receipt/product-data';
        if (orderReference && orderReference !== '') {
            url += '?order_reference=' + encodeURIComponent(orderReference);
        }
        
        console.log('Fetching URL:', url);
        
        fetch(url)
            .then(response => {
                if (!response.ok) throw new Error('HTTP error ' + response.status);
                return response.json();
            })
            .then(productData => {
                console.log('Data received from API:', productData.length, 'items');
                
                // Gunakan data langsung dari API (sudah difilter oleh controller)
                let filteredData = productData;
                
                let rows = '';
                let counter = 1;
                
                if (filteredData.length === 0) {
                    rows = '<tr><td colspan="12" class="text-center py-4 text-slate-500">Tidak ada data</td></tr>';
                } else {
                    // Urutkan data berdasarkan GR Order
                    filteredData.sort((a, b) => a.gr_order.localeCompare(b.gr_order));
                    
                    // Kelompokkan data berdasarkan product untuk reset sequence batch
                    const groupedByProduct = {};
                    filteredData.forEach(item => {
                        const productKey = item.product || 'Unknown';
                        if (!groupedByProduct[productKey]) {
                            groupedByProduct[productKey] = [];
                        }
                        groupedByProduct[productKey].push(item);
                    });
                    
                    // Proses setiap group
                    for (const [productName, items] of Object.entries(groupedByProduct)) {
                        let seq = 1;
                        items.forEach(item => {
                            let sequentialBatch = generateSequentialBatch(item.batch, seq);
                            
                            rows += '<tr class="hover:bg-purple-50 transition">';
                            rows += '<td class="px-4 py-2 border text-center">' + counter++ + '</td>';
                            rows += '<td class="px-4 py-2 border">' + escapeHtml(item.ref_order) + '</td>';
                            rows += '<td class="px-4 py-2 border">' + escapeHtml(item.gr_order) + '</td>';
                            rows += '<td class="px-4 py-2 border">' + escapeHtml(item.vehicle_code) + '</td>';
                            rows += '<td class="px-4 py-2 border">' + escapeHtml(item.license_plate) + '</td>';
                            rows += '<td class="px-4 py-2 border">' + escapeHtml(item.warehouse) + '</td>';
                            rows += '<td class="px-4 py-2 border">' + escapeHtml(item.product) + '</td>';
                            rows += '<td class="px-4 py-2 border"><span class="px-2 py-1 bg-purple-100 border border-purple-300 rounded text-xs font-mono font-bold text-purple-700">' + escapeHtml(sequentialBatch) + '</span></td>';
                            rows += '<td class="px-4 py-2 border">' + escapeHtml(item.location) + '</td>';
                            rows += '<td class="px-4 py-2 border text-right font-bold">' + formatNumber(parseFloat(item.qty)) + '</td>';
                            rows += '<td class="px-4 py-2 border">' + formatDate(item.production_date) + '</td>';
                            rows += '<td class="px-4 py-2 border">' + formatDate(item.posting_date) + '</td>';
                            rows += '</tr>';
                            seq++;
                        });
                    }
                }
                
                tbody.innerHTML = rows;
                document.getElementById('totalProductCount').innerText = filteredData.length;
            })
            .catch(error => {
                console.error('Error fetching product data:', error);
                tbody.innerHTML = '<tr><td colspan="12" class="text-center py-4 text-red-500">Error: ' + error.message + '</td></tr>';
            });
    }
    
    function exportProductToExcel() {
        let html = '<html><head><meta charset="UTF-8"><title>Item Product Full Report</title>';
        html += '<style>';
        html += 'th { background-color: #9333ea; color: white; padding: 8px; text-align: center; }';
        html += 'td { padding: 6px; border: 1px solid #ccc; }';
        html += 'table { border-collapse: collapse; width: 100%; }';
        html += '</style></head><body>';
        html += '<h2>Item Product Full Report</h2>';
        html += '<p>Generated: ' + new Date().toLocaleString() + '</p>';
        html += '<table border="1"><thead><tr>';
        html += '<th>No</th><th>Ref Order</th><th>GR Order</th><th>Vehicle Code</th>';
        html += '<th>License Plate</th><th>Warehouse</th><th>Product</th>';
        html += '<th>Batch</th><th>Location</th><th>Qty</th>';
        html += '<th>Production Date</th><th>Posting Date</th>';
        html += '</tr></thead><tbody>';
        
        const tbody = document.getElementById('productFullBody');
        const rows = tbody.querySelectorAll('tr');
        
        rows.forEach(function(row) {
            html += '<tr>';
            const cells = row.querySelectorAll('td');
            cells.forEach(function(cell) {
                html += '<td>' + cell.innerText + '</td>';
            });
            html += '</tr>';
        });
        
        html += '</tbody></table></body></html>';
        
        const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.href = url;
        link.download = 'item_product_full_' + new Date().toISOString().slice(0,19).replace(/:/g, '-') + '.xls';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }
    
    function closeProductModal() {
        const modal = document.getElementById('productModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }
    
    function previewPDFAll() {
        const orderReference = document.getElementById('orderReferenceSelect').value;
        let url = '{{ route("good-receipt.preview-pdf-all") }}';
        if (orderReference) {
            url += '?order_reference=' + encodeURIComponent(orderReference);
        }
        currentPDFUrl = '{{ route("good-receipt.export-pdf") }}' + (orderReference ? '?order_reference=' + encodeURIComponent(orderReference) : '');
        const modal = document.getElementById('pdfModal');
        const iframe = document.getElementById('pdfIframe');
        iframe.src = url;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function previewPDF(id) {
        let url = '{{ route("good-receipt.preview-pdf", ":id") }}';
        url = url.replace(':id', id);
        currentPDFUrl = '{{ route("good-receipt.print-pdf", ":id") }}'.replace(':id', id);
        const modal = document.getElementById('pdfModal');
        const iframe = document.getElementById('pdfIframe');
        iframe.src = url;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closePDFModal() {
        const modal = document.getElementById('pdfModal');
        const iframe = document.getElementById('pdfIframe');
        iframe.src = '';
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    
    function downloadPDF() {
        if (currentPDFUrl) {
            window.open(currentPDFUrl, '_blank');
        }
    }
    
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closePDFModal();
            closeProductModal();
        }
    });
    
    const pdfModal = document.getElementById('pdfModal');
    if (pdfModal) {
        pdfModal.addEventListener('click', function(event) {
            if (event.target === this) {
                closePDFModal();
            }
        });
    }
    
    const productModal = document.getElementById('productModal');
    if (productModal) {
        productModal.addEventListener('click', function(event) {
            if (event.target === this) {
                closeProductModal();
            }
        });
    }
</script> --}}
<script>
    let currentPDFUrl = '';
    
    function formatDate(dateString) {
        if (!dateString) return '-';
        let date = new Date(dateString);
        if (isNaN(date.getTime())) return '-';
        return date.getDate().toString().padStart(2, '0') + '/' + (date.getMonth() + 1).toString().padStart(2, '0') + '/' + date.getFullYear();
    }
    
    function formatNumber(num) {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(num);
    }
    
    function escapeHtml(text) {
        if (!text && text !== 0) return '';
        const div = document.createElement('div');
        div.textContent = text.toString();
        return div.innerHTML;
    }
    
    async function openProductModal() {
        const modal = document.getElementById('productModal');
        const tbody = document.getElementById('productFullBody');
        const orderReference = document.getElementById('orderReferenceSelect').value;
        
        if (!modal) {
            alert('Modal tidak ditemukan!');
            return;
        }
        
        // Tampilkan modal
        modal.classList.remove('hidden');
        tbody.innerHTML = '<tr><td colspan="12" class="text-center py-4">Sedang mengambil data...<\/td><\/tr>';
        document.body.style.overflow = 'hidden';
        
        try {
            let url = '/good-receipt/product-data';
            if (orderReference && orderReference !== '') {
                url += '?order_reference=' + encodeURIComponent(orderReference);
            }
            
            const response = await fetch(url);
            const productData = await response.json();
            
            console.log('Data diterima:', productData.length, 'items');
            
            if (productData.length === 0) {
                tbody.innerHTML = '<tr><td colspan="12" class="text-center py-4 text-slate-500">Tidak ada data<\/td><\/tr>';
                document.getElementById('totalProductCount').innerText = '0';
                return;
            }
            
            // Urutkan berdasarkan GR Order
            productData.sort((a, b) => a.gr_order.localeCompare(b.gr_order));
            
            let rows = '';
            let counter = 1;
            
            for (const item of productData) {
                rows += '<tr>';
                rows += '<td class="px-4 py-2 border text-center">' + counter++ + '<\/td>';
                rows += '<td class="px-4 py-2 border">' + escapeHtml(item.ref_order) + '<\/td>';
                rows += '<td class="px-4 py-2 border">' + escapeHtml(item.gr_order) + '<\/td>';
                rows += '<td class="px-4 py-2 border">' + escapeHtml(item.vehicle_code) + '<\/td>';
                rows += '<td class="px-4 py-2 border">' + escapeHtml(item.license_plate) + '<\/td>';
                rows += '<td class="px-4 py-2 border">' + escapeHtml(item.warehouse) + '<\/td>';
                rows += '<td class="px-4 py-2 border">' + escapeHtml(item.product) + '<\/td>';
                rows += '<td class="px-4 py-2 border"><span class="px-2 py-1 bg-purple-100 border border-purple-300 rounded text-xs font-mono font-bold text-purple-700">' + escapeHtml(item.batch) + '<\/span><\/td>';
                rows += '<td class="px-4 py-2 border">' + escapeHtml(item.location) + '<\/td>';
                rows += '<td class="px-4 py-2 border text-right font-bold">' + formatNumber(parseFloat(item.qty)) + '<\/td>';
                rows += '<td class="px-4 py-2 border">' + formatDate(item.production_date) + '<\/td>';
                rows += '<td class="px-4 py-2 border">' + formatDate(item.posting_date) + '<\/td>';
                rows += '<\/tr>';
            }
            
            tbody.innerHTML = rows;
            document.getElementById('totalProductCount').innerText = productData.length;
            
        } catch (error) {
            console.error('Error:', error);
            tbody.innerHTML = '<tr><td colspan="12" class="text-center py-4 text-red-500">Error: ' + error.message + '<\/td><\/tr>';
        }
    }
    
    function exportProductToExcel() {
        const tbody = document.getElementById('productFullBody');
        const rows = tbody.querySelectorAll('tr');
        
        if (rows.length === 0 || (rows.length === 1 && rows[0].innerText.includes('Tidak ada data'))) {
            alert('Tidak ada data untuk diexport');
            return;
        }
        
        let html = '<html><head><meta charset="UTF-8"><title>Item Product Full Report</title>';
        html += '<style>';
        html += 'th { background-color: #9333ea; color: white; padding: 8px; text-align: center; }';
        html += 'td { padding: 6px; border: 1px solid #ccc; }';
        html += 'table { border-collapse: collapse; width: 100%; }';
        html += '</style></head><body>';
        html += '<h2>Item Product Full Report</h2>';
        html += '<p>Generated: ' + new Date().toLocaleString() + '</p>';
        html += '<table border="1"><thead><tr>';
        html += '<th>No</th><th>Ref Order</th><th>GR Order</th><th>Vehicle Code</th>';
        html += '<th>License Plate</th><th>Warehouse</th><th>Product</th>';
        html += '<th>Batch</th><th>Location</th><th>Qty</th>';
        html += '<th>Production Date</th><th>Posting Date</th>';
        html += '<\/thead><tbody>';
        
        rows.forEach(function(row) {
            html += '<tr>';
            const cells = row.querySelectorAll('td');
            cells.forEach(function(cell) {
                html += '<td>' + cell.innerText + '</td>';
            });
            html += '</tr>';
        });
        
        html += '<\/tbody>｜｜DSML｜｜<\/body><\/html>';
        
        const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.href = url;
        link.download = 'item_product_full_' + new Date().toISOString().slice(0,19).replace(/:/g, '-') + '.xls';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }
    
    function closeProductModal() {
        const modal = document.getElementById('productModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }
    
    function previewPDFAll() {
        const orderReference = document.getElementById('orderReferenceSelect').value;
        let url = '{{ route("good-receipt.preview-pdf-all") }}';
        if (orderReference) {
            url += '?order_reference=' + encodeURIComponent(orderReference);
        }
        currentPDFUrl = '{{ route("good-receipt.export-pdf") }}' + (orderReference ? '?order_reference=' + encodeURIComponent(orderReference) : '');
        const modal = document.getElementById('pdfModal');
        const iframe = document.getElementById('pdfIframe');
        iframe.src = url;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function previewPDF(id) {
        let url = '{{ route("good-receipt.preview-pdf", ":id") }}';
        url = url.replace(':id', id);
        currentPDFUrl = '{{ route("good-receipt.print-pdf", ":id") }}'.replace(':id', id);
        const modal = document.getElementById('pdfModal');
        const iframe = document.getElementById('pdfIframe');
        iframe.src = url;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closePDFModal() {
        const modal = document.getElementById('pdfModal');
        const iframe = document.getElementById('pdfIframe');
        iframe.src = '';
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    
    function downloadPDF() {
        if (currentPDFUrl) {
            window.open(currentPDFUrl, '_blank');
        }
    }
    
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closePDFModal();
            closeProductModal();
        }
    });
    
    const pdfModal = document.getElementById('pdfModal');
    if (pdfModal) {
        pdfModal.addEventListener('click', function(event) {
            if (event.target === this) {
                closePDFModal();
            }
        });
    }
    
    const productModal = document.getElementById('productModal');
    if (productModal) {
        productModal.addEventListener('click', function(event) {
            if (event.target === this) {
                closeProductModal();
            }
        });
    }
</script>
@endsection