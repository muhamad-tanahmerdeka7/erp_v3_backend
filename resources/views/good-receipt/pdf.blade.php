<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Good Receipt Report</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
        }
        .filter-info {
            margin-bottom: 15px;
            padding: 8px;
            background-color: #f5f5f5;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #333;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 11px;
            font-weight: bold;
        }
        td {
            border: 1px solid #ddd;
            padding: 6px;
            vertical-align: top;
            font-size: 10px;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
        .grand-total {
            margin-top: 20px;
            text-align: right;
            font-weight: bold;
            font-size: 14px;
        }
        .page-break {
            page-break-before: always;
        }
        .text-right {
            text-align: right;
        }
        .badge {
            background-color: #f0f0f0;
            padding: 2px 5px;
            border-radius: 3px;
            font-family: monospace;
            font-size: 9px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>GOOD RECEIPT REPORT</h1>
        <p>Document Good Movement Warehouse</p>
        <p>Print Date: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    @if(request('order_reference'))
    <div class="filter-info">
        <strong>Filter:</strong> Order Reference = {{ request('order_reference') }}
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Ref Order</th>
                <th>GR Order</th>
                <th>Vehicle Code</th>
                <th>License Plate</th>
                <th>Warehouse</th>
                <th>Product</th>
                <th>Batch</th>
                <th>Location</th>
                <th>Qty</th>
                <th>Production Date</th>
                <th>Posting Date</th>
            </tr>
        </thead>
        <tbody>
            @php $counter = 1; @endphp
            @forelse($receipts as $receipt)
                @foreach($receipt->items as $item)
                    <tr>
                        @if($loop->first)
                            <td rowspan="{{ $receipt->items->count() }}">{{ $counter++ }}</td>
                            <td rowspan="{{ $receipt->items->count() }}">{{ $receipt->order_reference ?? '-' }}</td>
                            <td rowspan="{{ $receipt->items->count() }}">{{ $receipt->gr_number }}</td>
                            <td rowspan="{{ $receipt->items->count() }}">{{ $receipt->vehicle_code ?? '-' }}</td>
                            <td rowspan="{{ $receipt->items->count() }}">{{ $receipt->license_plate ?? '-' }}</td>
                            <td rowspan="{{ $receipt->items->count() }}">{{ $receipt->warehouse ?? '-' }}</td>
                        @endif
                        <td>{{ $item->material_name }}</td>
                        <td><span class="badge">{{ $item->batch ?? '-' }}</span></td>
                        <td>{{ $item->location ?? '-' }}</td>
                        <td class="text-right">{{ number_format($item->qty, 2) }}</td>
                        @if($loop->first)
                            <td rowspan="{{ $receipt->items->count() }}">{{ $receipt->production_date ? date('d/m/Y', strtotime($receipt->production_date)) : '-' }}</td>
                            <td rowspan="{{ $receipt->items->count() }}">{{ $receipt->posting_date ? date('d/m/Y', strtotime($receipt->posting_date)) : '-' }}</td>
                        @endif
                    </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="12" style="text-align: center;">No data available</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f5f5f5;">
                <td colspan="9" class="text-right"><strong>GRAND TOTAL</strong></td>
                <td class="text-right"><strong>{{ number_format($grandTotal, 2) }}</strong></td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>

    <div class="grand-total">
        Total Documents: {{ $receipts->count() }} | Total Quantity: {{ number_format($grandTotal, 2) }}
    </div>

    <div class="footer">
        Generated by Good Receipt System | {{ date('d/m/Y H:i:s') }}
    </div>
</body>
</html>