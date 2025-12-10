@extends('layouts.erp')

@section('content')
<h1 class="text-2xl font-bold mb-6">Create Quotation</h1>

<form method="POST" action="{{ route('quotations.store') }}" class="space-y-6">
    @csrf

    <!-- Customer -->
    <div>
        <label class="block font-semibold mb-1">Customer</label>
        <select name="customer_id" class="w-full bg-[#fef7e9] border rounded-lg px-3 py-2" required>
            <option value="">Select Customer</option>
            @foreach($customers as $c)
            <option value="{{ $c->id }}">{{ $c->name }} - {{ $c->phone }}</option>
            @endforeach
        </select>
    </div>

    <!-- Date -->
    <div>
        <label class="block font-semibold mb-1">Quotation Date</label>
        <input type="date" name="date"
            value="{{ date('Y-m-d') }}"
            class="w-full bg-[#fef7e9] border rounded-lg px-3 py-2"
            required>
    </div>

    <hr class="my-6">

    <!-- Items Section -->
    <div class="flex justify-between items-center">
        <h2 class="text-xl font-semibold">Items</h2>

        <!-- THE BUTTON YOU COULDN’T SEE -->
        <button type="button" id="addItem"
            class="bg-[#553527] text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Add Item
        </button>
    </div>

    <table class="w-full mt-3" id="itemsTable">
        <thead>
            <tr class="border-b text-left">
                <th class="py-2">Name</th>
                <th class="py-2">Description</th>
                <th class="py-2">W</th>
                <th class="py-2">H</th>
                <th class="py-2">D</th>
                <th class="py-2">Qty</th>
                <th class="py-2">Unit Price</th>
                <th class="py-2">Total</th>
                <th class="py-2">Color</th>
                <th class="py-2">Material</th>
                <th class="py-2"></th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <hr class="my-6">

    <!-- Terms -->
    <div>
        <div>
            <label class="block font-semibold mb-1">Terms (fixed)</label>

            @php
            $defaultTerms =
            "Payment Terms:
            60% payment upon contract signing (PO) and advance payment to begin production.
            30% payment after carpentry completion and before finishing stage.
            10% payment after final delivery and installation inspection.

            Delivery Terms:
            Estimated delivery time is 50 days after PO issuance and receipt of advance payment.";

            $lines = preg_split('/\r\n|\r|\n/', trim($defaultTerms));
            @endphp

            <div class="section">
                <h2>Terms & Conditions</h2>

                <div style="padding-left:5px; line-height:1.6;">
                    @foreach ($lines as $line)
                    @php $trimmed = trim($line); @endphp

                    @if ($trimmed === '')
                    <br>
                    @elseif (str_ends_with($trimmed, 'Terms:'))
                    <p style="font-weight:bold; margin:10px 0 5px 0;">{{ $trimmed }}</p>
                    @else
                    <div style="margin-left:15px;">
                        • {{ $trimmed }}
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>


            <p class="text-sm text-gray-500 mt-1">
                Terms will be added automatically. You can edit them later from the Edit page.
            </p>
        </div>


        <button type="submit"
            class="bg-[#553527] text-white px-6 py-3 rounded-lg hover:bg-blue-700 mt-6">
            Save Quotation
        </button>

</form>
<div id="descModal" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-[600px]">
        <h2 class="text-xl font-semibold mb-3">Edit Description</h2>

        <textarea id="descModalTextarea" class="w-full h-60 p-3 border rounded-lg"></textarea>

        <div class="flex justify-end mt-4 space-x-2">
            <button id="descCancel" class="px-4 py-2 bg-gray-300 rounded-lg">Cancel</button>
            <button id="descSave" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Save</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>

</script>
@endsection