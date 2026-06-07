<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Label Batch Production</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { background-color: white !important; }
            .no-print { display: none !important; }
            .label-box { break-inside: avoid; border: none !important; box-shadow: none !important; }
            .print-wrapper { display: block !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-slate-200">

    <div class="print-wrapper min-h-screen flex flex-col items-center justify-center p-8">

        <div class="mb-6 no-print flex gap-4 w-full justify-center">
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2 rounded-xl shadow transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Label Sekarang
            </button>
            <a href="{{ route('reports.show-print-batch') }}" class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-medium px-6 py-2 rounded-xl shadow-sm transition flex items-center gap-2">
                Kembali
            </a>
        </div>

        <div class="flex flex-wrap justify-center gap-6">
            @foreach($selectedOrders as $order)
            @php
                // Data yang akan disimpan di dalam QR Code
                $qrData = "Produk: " . $order->product . "\n" .
                          "Batch: " . $order->batch_number . "\n" .
                          "Expired: " . \Carbon\Carbon::parse($order->expired_date)->format('d F Y');
            @endphp

            <div class="label-box bg-white p-6 rounded-lg shadow-md border border-slate-200 flex items-center gap-6 w-[460px] h-[220px]">
                
                <div class="flex-shrink-0">
                    {{-- QR Code sekarang menggunakan variabel $qrData --}}
                    {!! QrCode::size(130)->margin(1)->generate($qrData) !!}
                </div>

                <div class="flex flex-col justify-center text-[15px] text-black w-full overflow-hidden">
                    <div class="grid grid-cols-[105px_10px_1fr] mb-3">
                        <span class="font-medium">Nama Produk</span>
                        <span>:</span>
                        <span class="font-semibold whitespace-nowrap overflow-hidden text-ellipsis">{{ $order->product }}</span>
                    </div>
                    
                    <div class="grid grid-cols-[105px_10px_1fr] mb-3">
                        <span class="font-medium">Batch</span>
                        <span>:</span>
                        <span>{{ $order->batch_number }}</span>
                    </div>
                    
                    <div class="grid grid-cols-[105px_10px_1fr]">
                        <span class="font-medium">Expired</span>
                        <span>:</span>
                        <span>{{ \Carbon\Carbon::parse($order->expired_date)->translatedFormat('d F Y') }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>