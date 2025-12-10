@extends('layouts.erp')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Quotation #{{ $quotation->id }}</h1>

    <a href="{{ route('quotations.pdf', $quotation->id) }}"
        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        Download PDF
    </a>
</div>

<a href="{{ route('quotations.edit', $quotation->id) }}"
    class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
    Edit Quotation
</a>

<!-- Customer Info -->
<div class="bg-white p-6 shadow rounded-lg mb-6">
    <h2 class="text-xl font-semibold mb-2">Client Information</h2>

    <p><strong>Name:</strong> {{ $quotation->customer->name }}</p>
    <p><strong>Phone:</strong> {{ $quotation->customer->phone }}</p>
    <p><strong>Date:</strong> {{ $quotation->date }}</p>
</div>

<!-- Items -->
<div class="bg-white p-6 shadow rounded-lg mb-6">
    <h2 class="text-xl font-semibold mb-2">Items</h2>

    <table class="w-full">
        <thead>
            <tr class="border-b">
                <th class="text-left py-2">Name</th>
                <th class="text-left py-2">Description</th>
                <th class="text-left py-2">Qty</th>
                <th class="text-left py-2">Price</th>
                <th class="text-left py-2">Total</th>
            </tr>
        </thead>

        <tbody>
            @foreach($quotation->items as $item)
            <tr class="border-b">
                <td class="py-2">{{ $item->item_name }}</td>
                <td class="py-2">{{ $item->description }}</td>
                <td class="py-2">{{ $item->qty }}</td>
                <td class="py-2">{{ number_format($item->unit_price, 2) }}</td>
                <td class="py-2">{{ number_format($item->total_price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="text-right font-bold text-lg mt-4">
        Total Amount: {{ number_format($quotation->calculated_total, 2) }}
    </div>
</div>

<!-- Terms -->
<div class="bg-white p-6 shadow rounded-lg">

    <h2 class="text-xl font-semibold mb-2">Terms</h2>
    <p class="text-gray-700 whitespace-pre-line">{{ $quotation->terms }}</p>
</div>

@endsection