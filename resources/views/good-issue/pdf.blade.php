<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Good Issue - {{ $issue->issue_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 8px; text-align: left; }
        .data-table th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>GOOD ISSUE DOCUMENT</h1>
        <p>No: <strong>{{ $issue->issue_number }}</strong></p>
    </div>

    <table class="info-table">
        <tr>
            <td><strong>Warehouse:</strong> {{ $issue->warehouse }}</td>
            <td><strong>Date:</strong> {{ date('d/m/Y', strtotime($issue->issue_date)) }}</td>
        </tr>
        <tr>
            <td><strong>Vehicle:</strong> {{ $issue->vehicle_code ?? '-' }}</td>
            <td><strong>Notes:</strong> {{ $issue->notes ?? '-' }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Material Name</th>
                <th>Batch</th>
                <th>Location</th>
                <th class="text-right">Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach($issue->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->material_name }}</td>
                <td>{{ $item->batch ?? '-' }}</td>
                <td>{{ $item->location ?? '-' }}</td>
                <td class="text-right">{{ number_format($item->qty, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-right"><strong>TOTAL</strong></td>
                <td class="text-right"><strong>{{ number_format($issue->items->sum('qty'), 2) }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <br><br>
    <table style="width: 100%; text-align: center;">
        <tr>
            <td>Prepared By,<br><br><br>(__________)</td>
            <td>Approved By,<br><br><br>(__________)</td>
        </tr>
    </table>
</body>
</html>