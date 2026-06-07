@extends('layouts.app')
@section('header', 'Dashboard System')

@section('content')
<!-- STATS GRID -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
    <!-- Card 1 -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        </div>
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pending PO</p>
            {{-- <p class="text-2xl font-black text-slate-800">{{ $stats['do_pending'] }}</p> --}}
        </div>
    </div>
    <!-- Duplikasi card di atas untuk stats lainnya -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        </div>
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Good Receipt</p>
            {{-- <p class="text-2xl font-black text-slate-800">{{ $stats['do_pending'] }}</p> --}}
        </div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        </div>
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Good issue</p>
            {{-- <p class="text-2xl font-black text-slate-800">{{ $stats['do_pending'] }}</p> --}}
        </div>
    </div>
</div>

<!-- TABLE SECTION -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mt-8">
    <div class="px-6 py-4 border-b border-slate-100">
        <h2 class="font-bold text-slate-800">Recent Inventory Transactions</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50/50 text-slate-500 text-[11px] uppercase font-bold tracking-widest">
                <tr>
                    <th class="px-6 py-4">Transaction</th>
                    <th class="px-6 py-4">Ref Number</th>
                    <th class="px-6 py-4 hidden md:table-cell">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                {{-- @foreach($stats['recent_transactions'] as $tx)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4 text-sm font-medium text-slate-700">{{ $tx['type'] }}</td>
                    <td class="px-6 py-4 text-sm font-mono text-blue-600">{{ $tx['number'] }}</td>
                    <td class="px-6 py-4 hidden md:table-cell">
                        <span class="px-3 py-1 text-[10px] font-bold uppercase rounded-full bg-green-50 text-green-600 border border-green-100">
                            {{ $tx['status'] }}
                        </span>
                    </td>
                </tr>
                @endforeach --}}
            </tbody>
        </table>
    </div>
</div>
@endsection