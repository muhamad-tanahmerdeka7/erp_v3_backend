<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Good Receipt - {{ $receipt->gr_number }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 20px;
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
        .info-box {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
        }
        .info-row {
            margin-bottom: 8px;
        }
        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 150px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #333;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-size: 11px;
        }
        td {
            border: 1px solid #ddd;
            padding: 8px;
            font-size: 11px;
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
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            background-color: #f0f0f0;
            padding: 2px 5px;
            border-radius: 3px;
            font-family: monospace;
        }
        
        /* PERBAIKAN: Signature horizontal (ke samping) */
        .signature-table {
    width: 100%;
    margin-top: 60px;
    border: none;
}

.signature-table td {
    border: none;
    text-align: center;
    vertical-align: top;
    width: 33%;
}

.signature-space {
    height: 70px;
}

.signature-name {
    border-top: 1px solid #000;
    padding-top: 5px;
    font-weight: bold;
}

.signature-role {
    font-size: 10px;
    color: #666;
}
        
        /* Styling untuk total row */
        .total-row {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .total-label {
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>GOOD RECEIPT</h1>
        <p>Warehouse Goods Movement Document</p>
    </div>

    <div class="info-box">
        <div class="info-row">
            <span class="info-label">GR Number:</span>
            <span>{{ $receipt->gr_number }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Order Reference:</span>
            <span>{{ $receipt->order_reference ?? '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Production Date:</span>
            <span>{{ $receipt->production_date ? date('d/m/Y', strtotime($receipt->production_date)) : '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Posting Date:</span>
            <span>{{ $receipt->posting_date ? date('d/m/Y', strtotime($receipt->posting_date)) : '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Material Document:</span>
            <span>{{ $receipt->material_document ?? '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Vehicle Code:</span>
            <span>{{ $receipt->vehicle_code ?? '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">License Plate:</span>
            <span>{{ $receipt->license_plate ?? '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Warehouse:</span>
            <span>{{ $receipt->warehouse ?? '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Driver Name:</span>
            <span>{{ $receipt->driver_name ?? '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Logistic PIC:</span>
            <span>{{ $receipt->logistic_pic ?? '-' }}</span>
        </div>
        @if($receipt->temperature_1 || $receipt->temperature_2 || $receipt->temperature_3)
        <div class="info-row">
            <span class="info-label">Temperature:</span>
            <span>{{ $receipt->temperature_1 ?? '-' }}°C / {{ $receipt->temperature_2 ?? '-' }}°C / {{ $receipt->temperature_3 ?? '-' }}°C</span>
        </div>
        @endif
        @if($receipt->remarks)
        <div class="info-row">
            <span class="info-label">Remarks:</span>
            <span>{{ $receipt->remarks }}</span>
        </div>
        @endif
    </div>

    <h3>Items Detail</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Product Name</th>
                <th>Batch Number</th>
                <th>Quantity</th>
                <th>Location</th>
                <th>Temperature</th>
                <th>Expired Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($receipt->items as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->material_name }}</td>
                <td><span class="badge">{{ $item->batch ?? '-' }}</span></td>
                <td class="text-right">{{ number_format($item->qty, 2) }}</td>
                <td>{{ $item->location ?? '-' }}</td>
                <td class="text-center">{{ $item->temperature ?? '-' }}°C</td>
                <td class="text-center">{{ $item->expired_date ? date('d/m/Y', strtotime($item->expired_date)) : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3" class="total-label">TOTAL</td>
                <td class="text-right"><strong>{{ number_format($receipt->items->sum('qty'), 2) }}</strong></td>
                <td colspan="3"></td>
            </tr>
        </tfoot>
    </table>

    {{-- SIGNATURE HORIZONTAL (KE SAMPING) --}}
   <table class="signature-table">
    <tr>
        <td>
            <div class="signature-space"></div>
            <div class="signature-name">Received by</div>
            <div class="signature-role">(Warehouse Staff)</div>
        </td>

        <td>
            <div class="signature-space"></div>
            <div class="signature-name">Checked by</div>
            <div class="signature-role">(Logistic)</div>
        </td>

        <td>
            <div class="signature-space"></div>
            <div class="signature-name">Approved by</div>
            <div class="signature-role">(Manager)</div>
        </td>
    </tr>
</table>

    <div class="footer">
        Printed on {{ date('d/m/Y H:i:s') }} | Document: {{ $receipt->gr_number }}
    </div>
</body>
</html>