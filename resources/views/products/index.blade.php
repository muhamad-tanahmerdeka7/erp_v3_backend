@extends('layouts.app')
@section('header', 'Product Master Data')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <table class="w-full">
        <thead>
            <tr class="text-left text-gray-600 border-b">
                <th class="pb-3">Code</th>
                <th class="pb-3">Name</th>
                <th class="pb-3">Category</th>
                <th class="pb-3">Stock Level</th>
                <th class="pb-3">Unit</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr class="border-b last:border-0">
                <td class="py-4 font-bold">{{ $product->code }}</td> <!--[cite: 10] -->
                <td class="py-4">{{ $product->name }}</td> <!--[cite: 10] -->
                <td class="py-4 text-gray-500">{{ $product->category }}</td>
                <td class="py-4">
                    <div class="w-full bg-gray-200 rounded-full h-2 w-32">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: 70%"></div>
                    </div>
                </td>
                <td class="py-4">{{ $product->unit }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection