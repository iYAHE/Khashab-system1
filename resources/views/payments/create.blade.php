@extends('layouts.erp')

@section('content')
<div class="p-6">

    <h1 class="text-2xl font-bold text-[#553527] mb-4">Record Payment</h1>

    <form method="POST" action="{{ route('payments.store') }}">
        @csrf

        <!-- Category -->
        <label>Payment Category</label>
        <select name="category" id="categorySelect"
            class="border rounded-lg w-full mb-3 p-2">
            <option value="project_payment">Project Payment</option>
            <option value="business_expense">Business Expense</option>
        </select>

        <!-- Project selection -->
        <div id="projectSelectWrapper">
            <label>Project</label>
            <select name="project_id" class="border rounded-lg w-full mb-3 p-2">
                @foreach($projects as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>
        </div>

        <label>Amount</label>
        <input type="number" step="0.01" name="amount"
            class="border rounded-lg w-full mb-3 p-2">

        <label>Payment Type</label>
        <select name="type" class="border rounded-lg w-full mb-3 p-2">
            <option value="received">Received (Income)</option>
            <option value="outstanding">Outstanding (To Pay)</option>
            <option value="project_expense">Project Expense</option>
        </select>

        <label>Method</label>
        <input name="method" class="border rounded-lg w-full mb-3 p-2"
            placeholder="Cash, Bank Transfer, Visa...">

        <label>Notes</label>
        <textarea name="notes" class="border rounded-lg w-full mb-3 p-2"></textarea>

        <label>Date</label>
        <input type="date" name="payment_date"
            class="border rounded-lg w-full mb-3 p-2">

        <button class="px-4 py-2 bg-[#553527] text-white rounded-lg">
            Save Payment
        </button>
    </form>

</div>

<script>
    const categoryDropdown = document.getElementById("categorySelect");
    const projectWrapper = document.getElementById("projectSelectWrapper");

    function toggleProjectField() {
        projectWrapper.style.display =
            categoryDropdown.value === "project_payment" ? "block" : "none";
    }

    toggleProjectField(); // On page load
    categoryDropdown.addEventListener("change", toggleProjectField);
</script>

@endsection