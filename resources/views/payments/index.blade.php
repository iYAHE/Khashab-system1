@extends('layouts.erp')

@section('content')
<div class="p-6">

    <h1 class="text-3xl font-bold text-[#553527] mb-6">Payments Dashboard</h1>

    <a href="{{ route('payments.create') }}"
        class="px-4 py-2 bg-[#553527] text-white rounded-lg mb-4 inline-block">
        + Record Payment
    </a>
    <form method="GET" action="{{ route('payments.index') }}" class="mb-6">
        <label class="block mb-1 text-sm font-medium">Filter by Project</label>

        <div class="flex gap-3">
            <select name="project_id" class="border rounded-lg p-2 w-64">
                <option value="">All Projects</option>

                @foreach($projects as $proj)
                <option value="{{ $proj->id }}"
                    {{ $projectId == $proj->id ? 'selected' : '' }}>
                    {{ $proj->name }}
                </option>
                @endforeach
            </select>

            <button class="px-4 py-2 bg-[#553527] text-white rounded-lg">
                Filter
            </button>
        </div>
    </form>
    @if($projectId)
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        <!-- INCOME TABLE -->
        <div class="bg-[#fef7e9] p-6 rounded-xl shadow">
            <h2 class="text-xl font-semibold mb-4 text-green-700">Project Income</h2>

            <table class="w-full text-sm mb-3">
                <thead>
                    <tr class="border-b">
                        <th class="p-2 text-left">Amount</th>
                        <th class="p-2 text-left">Method</th>
                        <th class="p-2 text-left">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projectIncome as $inc)
                    <tr class="border-b">
                        <td class="p-2 text-green-700 font-semibold">
                            EGP {{ number_format($inc->amount, 0) }}
                        </td>
                        <td class="p-2">{{ $inc->method ?? '—' }}</td>
                        <td class="p-2">{{ $inc->payment_date }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- TOTAL INCOME -->
            <div class="text-green-700 font-bold text-lg mt-2">
                Total Income: EGP {{ number_format($totalIncome, 0) }}
            </div>
        </div>

        <!-- EXPENSE TABLE -->
        <div class="bg-[#fef7e9] p-6 rounded-xl shadow">
            <h2 class="text-xl font-semibold mb-4 text-red-700">Project Expenses</h2>

            <table class="w-full text-sm mb-3">
                <thead>
                    <tr class="border-b">
                        <th class="p-2 text-left">Amount</th>
                        <th class="p-2 text-left">Method</th>
                        <th class="p-2 text-left">Notes</th>
                        <th class="p-2 text-left">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projectExpenses as $exp)
                    <tr class="border-b">
                        <td class="p-2 text-red-700 font-semibold">
                            EGP {{ number_format($exp->amount, 0) }}
                        </td>
                        <td class="p-2">{{ $exp->method ?? '—' }}</td>
                        <td class="p-2">{{ $exp->notes ?? '' }}</td>
                        <td class="p-2">{{ $exp->payment_date }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- TOTAL EXPENSES -->
            <div class="text-red-700 font-bold text-lg mt-2">
                Total Expenses: EGP {{ number_format($totalExpenses, 0) }}
            </div>
        </div>

    </div>
    @php
    $netIncome = $projectBudget - $projectTotalCost;
    @endphp
    <!-- OUTSTANDING BALANCE -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6 mb-8">

        <!-- OUTSTANDING BALANCE -->
        <div class="text-center p-6 bg-[#fef7e9] rounded-xl shadow font-bold text-xl">
            <div class="mb-2">Project Budget: EGP {{ number_format($projectBudget, 0) }}</div>
            <div class="mb-2">Income Received: EGP {{ number_format($totalIncome, 0) }}</div>

            <span class="{{ $outstanding >= 0 ? 'text-green-700' : 'text-red-700' }}">
                Outstanding Balance (Budget - Income): EGP {{ number_format($outstanding, 0) }}
            </span>

            <!-- NET INCOME (Budget - Total Cost) -->
            <div class="mt-3">
                <span class="text-gray-700">Net Income (Budget - Cost):</span>
                <span class="{{ $netIncome >= 0 ? 'text-green-700' : 'text-red-700' }}">
                    EGP {{ number_format($netIncome, 0) }}
                </span>
            </div>
        </div>

        <!-- OUTSTANDING COST -->
        <div class="text-center p-6 bg-[#fef7e9] rounded-xl shadow font-bold text-xl">
            <div class="mb-2">Total Expected Cost: EGP {{ number_format($projectTotalCost, 0) }}</div>
            <div class="mb-2">Actual Expenses Recorded: EGP {{ number_format($totalExpenses, 0) }}</div>

            <span class="{{ $outstandingCost >= 0 ? 'text-green-700' : 'text-red-700' }}">
                Outstanding Cost (Expected - Recorded): EGP {{ number_format($outstandingCost, 0) }}
            </span>

            <!-- NET INCOME ALSO SHOWN HERE FOR SYMMETRY -->
            <div class="mt-3">
                <span class="text-gray-700">Net Income (Budget - Cost):</span>
                <span class="{{ $netIncome >= 0 ? 'text-green-700' : 'text-red-700' }}">
                    EGP {{ number_format($netIncome, 0) }}
                </span>
            </div>
        </div>
    </div>



    @endif


    <!-- BUSINESS EXPENSES -->
    <div class="bg-[#fef7e9] p-6 rounded-xl shadow mb-8">
        <h2 class="text-xl font-semibold mb-4">Business Expenses</h2>

        <table class="w-full text-sm">
            <thead>
                <tr class="border-b">
                    <th class="p-2 text-left">Amount</th>
                    <th class="p-2 text-left">Method</th>
                    <th class="p-2 text-left">Notes</th>
                    <th class="p-2 text-left">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($businessExpenses as $exp)
                <tr class="border-b">
                    <td class="p-2 text-red-600">EGP {{ number_format($exp->amount, 0) }}</td>
                    <td class="p-2">{{ $exp->method ?? '—' }}</td>
                    <td class="p-2">{{ $exp->notes ?? '' }}</td>
                    <td class="p-2">{{ $exp->payment_date }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection