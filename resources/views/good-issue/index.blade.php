@extends('layouts.app')

@section('title', 'Document Good Issue')
@section('header', 'Document Good Issue')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Good Issue Documents</h2>
            <p class="text-sm text-slate-500">Manage and track all warehouse issues</p>
        </div>
        <a href="{{ route('good-issue.create') }}" class="px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition shadow-sm flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Create Issue
        </a>
    </div>

    <div class="bg-white p-4 rounded-2xl shadow border border-slate-200">
        <form action="{{ route('good-issue.index') }}" method="GET" class="flex gap-4 items-end">
            <div class="flex-1">
                <label class="text-xs font-semibold text-slate-500 mb-1">Filter by Issue Number</label>
                <select name="issue_number" class="w-full rounded-xl border-slate-300 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- All Numbers --</option>
                    @foreach($allIssueNumbers as $num)
                        <option value="{{ $num }}" {{ request('issue_number') == $num ? 'selected' : '' }}>{{ $num }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-5 py-2 bg-slate-800 text-white rounded-xl text-sm font-medium hover:bg-slate-900 transition">Filter</button>
            <a href="{{ route('good-issue.index') }}" class="px-5 py-2 bg-slate-200 text-slate-700 rounded-xl text-sm font-medium hover:bg-slate-300 transition">Reset</a>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow border border-slate-200 overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-100 text-slate-700 uppercase text-xs font-bold">
                <tr>
                    <th class="px-4 py-3 text-left">No</th>
                    <th class="px-4 py-3 text-left">Issue #</th>
                    <th class="px-4 py-3 text-left">Warehouse</th>
                    <th class="px-4 py-3 text-left">Material</th>
                    <th class="px-4 py-3 text-right">Qty</th>
                    <th class="px-4 py-3 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @php $grandTotal = 0; @endphp
                @forelse($issues as $index => $issue)
                    @foreach($issue->items as $itemIndex => $item)
                    @php $grandTotal += $item->qty; @endphp
                    <tr class="hover:bg-slate-50 transition">
                        @if($itemIndex === 0)
                        <td class="px-4 py-3 border-r" rowspan="{{ $issue->items->count() }}">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 font-bold text-indigo-600 border-r" rowspan="{{ $issue->items->count() }}">{{ $issue->issue_number }}</td>
                        <td class="px-4 py-3 border-r" rowspan="{{ $issue->items->count() }}">{{ $issue->warehouse }}</td>
                        @endif
                        <td class="px-4 py-3 text-slate-600">{{ $item->material_name }}</td>
                        <td class="px-4 py-3 font-mono font-bold text-slate-800 text-right">{{ number_format($item->qty, 2) }}</td>
                        @if($itemIndex === 0)
                        <td class="px-4 py-3 text-center border-l" rowspan="{{ $issue->items->count() }}">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('good-issue.show', $issue->id) }}" class="text-blue-500 hover:text-blue-700 transition" title="View Detail">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                </a>
                                <form action="{{ route('good-issue.destroy', $issue->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this issue?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700 transition" title="Delete">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                @empty
                    <tr><td colspan="6" class="text-center py-10 text-slate-500">No Data Available</td></tr>
                @endforelse
            </tbody>
            @if($grandTotal > 0)
            <tfoot class="bg-slate-50 font-bold border-t-2 border-slate-200">
                <tr>
                    <td colspan="4" class="px-4 py-3 text-right">GRAND TOTAL</td>
                    <td class="px-4 py-3 text-right">{{ number_format($grandTotal, 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection