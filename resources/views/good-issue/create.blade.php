@extends('layouts.app')

@section('title', 'Create Good Issue')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-slate-800">Create New Good Issue</h2>
        <a href="{{ route('good-issue.index') }}" class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-xl font-medium transition">
            &larr; Back
        </a>
    </div>

    <form action="{{ route('good-issue.store') }}" method="POST" class="space-y-6">
        @csrf
        <div class="bg-white p-6 rounded-2xl shadow border border-slate-200 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Issue Number</label>
                <input type="text" name="issue_number" class="w-full rounded-xl border-slate-300 focus:ring-indigo-500" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Warehouse</label>
                <input type="text" name="warehouse" class="w-full rounded-xl border-slate-300 focus:ring-indigo-500" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Issue Date</label>
                <input type="date" name="issue_date" value="{{ date('Y-m-d') }}" class="w-full rounded-xl border-slate-300 focus:ring-indigo-500" required>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow border border-slate-200">
            <h3 class="font-bold text-slate-800 mb-4">Items Details</h3>
            <table class="w-full text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Material</th>
                        <th class="px-4 py-2 text-left w-32">Qty</th>
                        <th class="px-4 py-2 text-left w-32">Batch</th>
                        <th class="px-4 py-2 text-center w-20">Action</th>
                    </tr>
                </thead>
                <tbody id="itemsBody">
                    <tr class="item-row">
                        <td class="p-2">
                            <select name="items[0][material_name]" class="material-select w-full border rounded-lg p-2" required>
                                <option value="">Select Material</option>
                                @foreach($materials as $m)
                                    <option value="{{ $m->name }}">{{ $m->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="p-2"><input type="number" name="items[0][qty]" class="w-full border rounded-lg p-2" step="0.01" required></td>
                        <td class="p-2"><input type="text" name="items[0][batch]" class="w-full border rounded-lg p-2"></td>
                        <td class="p-2 text-center"><button type="button" class="text-red-500 font-bold" onclick="removeRow(this)">X</button></td>
                    </tr>
                </tbody>
            </table>
            <button type="button" onclick="addRow()" class="mt-4 px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700">+ Add Row</button>
        </div>

        <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold transition">Save Good Issue</button>
    </form>
</div>

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    let rowCount = 1;
    $(document).ready(function() { $('.material-select').select2(); });

    function addRow() {
        let tbody = document.getElementById('itemsBody');
        let newRow = `
            <tr class="item-row">
                <td class="p-2">
                    <select name="items[${rowCount}][material_name]" class="material-select w-full border rounded-lg p-2" required>
                        <option value="">Select Material</option>
                        @foreach($materials as $m)
                            <option value="{{ $m->name }}">{{ $m->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td class="p-2"><input type="number" name="items[${rowCount}][qty]" class="w-full border rounded-lg p-2" step="0.01" required></td>
                <td class="p-2"><input type="text" name="items[${rowCount}][batch]" class="w-full border rounded-lg p-2"></td>
                <td class="p-2 text-center"><button type="button" class="text-red-500 font-bold" onclick="removeRow(this)">X</button></td>
            </tr>`;
        tbody.insertAdjacentHTML('beforeend', newRow);
        $('.material-select').select2();
        rowCount++;
    }

    function removeRow(btn) { btn.closest('tr').remove(); }
</script>
@endpush
@endsection