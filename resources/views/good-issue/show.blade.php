@extends('layouts.app')

@section('title', 'Detail Good Issue')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Detail Good Issue #{{ $issue->issue_number }}</h2>
            <p class="text-sm text-slate-500">View detailed information of this transaction</p>
        </div>
        <a href="{{ route('good-issue.index') }}" class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-xl font-medium transition">
            &larr; Back to List
        </a>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow border border-slate-200 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label class="text-xs font-bold text-slate-400 uppercase">Warehouse</label>
            <p class="text-slate-800 font-medium">{{ $issue->warehouse }}</p>
        </div>
        <div>
            <label class="text-xs font-bold text-slate-400 uppercase">Issue Date</label>
            <p class="text-slate-800 font-medium">{{ date('d/m/Y', strtotime($issue->issue_date)) }}</p>
        </div>
        <div>
            <label class="text-xs font-bold text-slate-400 uppercase">Vehicle Code</label>
            <p class="text-slate-800 font-medium">{{ $issue->vehicle_code ?? '-' }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow border border-slate-200 overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3 text-left">Material Name</th>
                    <th class="px-6 py-3 text-left">Batch</th>
                    <th class="px-6 py-3 text-left">Location</th>
                    <th class="px-6 py-3 text-right">Qty</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($issue->items as $item)
                <tr>
                    <td class="px-6 py-4">{{ $item->material_name }}</td>
                    <td class="px-6 py-4">{{ $item->batch ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $item->location ?? '-' }}</td>
                    <td class="px-6 py-4 text-right font-mono font-bold">{{ number_format($item->qty, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-slate-50">
                <tr>
                    <td colspan="3" class="px-6 py-3 text-right font-bold">TOTAL</td>
                    <td class="px-6 py-3 text-right font-bold text-indigo-600">
                        {{ number_format($issue->items->sum('qty'), 2) }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection