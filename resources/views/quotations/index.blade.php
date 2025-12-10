@extends('layouts.erp')

@section('content')
<h1 class="text-2xl font-bold mb-6">Quotations</h1>

<!-- Add Button -->
<div class="flex justify-end mb-4">
    <a href="{{ route('quotations.create') }}"
        class="bg-[#553527] text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Add Quotation
    </a>
</div>

<!-- Table -->
<div class="bg-[#fef7e9] shadow rounded-lg p-6">
    <table class="w-full">
        <thead>
            <tr class="border-b">
                <th class="text-left py-2">ID</th>
                <th class="text-left py-2">Customer</th>
                <th class="text-left py-2">Date</th>
                <th class="text-left py-2">Total</th>
                <th class="text-left py-2">Status</th>
                <th class="text-right py-2">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($quotations as $q)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-2">{{ $q->id }}</td>
                <td class="py-2">{{ $q->customer->name ?? '—' }}</td>
                <td class="py-2">{{ $q->date }}</td>
                <td class="py-2">{{ number_format($q->calculated_total, 2) }}</td>
                <td class="py-2 capitalize">{{ $q->status }}</td>

                <td class="py-2 text-right">
                    <a href="{{ route('quotations.show', $q->id) }}"
                        class="bg-green-600 text-white px-3 py-1 rounded-md text-sm hover:bg-green-700">
                        View
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection