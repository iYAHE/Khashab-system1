@extends('layouts.erp')

@section('content')
<div class="p-6">

    <!-- Title -->
    <h1 class="text-3xl text-[#553527] font-semibold mb-6">Khashab ERP Dashboard</h1>

    <!-- KPI CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-[#fef7e9] shadow rounded-xl p-5">
            <h3 class="text-sm text-gray-500">Total Clients</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalCustomers }}</p>
        </div>

        <div class="bg-[#fef7e9] shadow rounded-xl p-5">
            <h3 class="text-sm text-gray-500">Total Projects</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalProjects }}</p>
        </div>

        <div class="bg-[#fef7e9] shadow rounded-xl p-5">
            <h3 class="text-sm text-gray-500">Projects in Production</h3>
            <p class="text-3xl font-bold mt-2">{{ $pendingProjects }}</p>
        </div>

        <div class="bg-[#fef7e9] shadow rounded-xl p-5">
            <h3 class="text-sm text-gray-500">Accepted Quotations</h3>
            <p class="text-3xl font-bold mt-2">{{ $acceptedQuotations }}</p>
        </div>
    </div>

    <!-- SALES + LEAD SOURCES -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

        <!-- Sales Card -->
        <div class="bg-[#fef7e9] rounded-xl p-6 col-span-2">
            <h3 class="text-lg font-semibold mb-4">Sales (Last 30 Days)</h3>
            <p class="text-4xl font-bold text-green-600">
                EGP {{ number_format($salesLast30, 0) }}
            </p>

            <canvas id="sales_chart" class="mt-6"></canvas>
        </div>

        <!-- Lead Sources -->
        <div class="bg-[#fef7e9] rounded-xl p-6">
            <h3 class="text-lg font-semibold mb-4">Lead Sources</h3>
            <canvas id="lead_chart"></canvas>
        </div>

    </div>

    <!-- RECENT PROJECTS + QUOTATIONS -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Recent Projects -->
        <div class="bg-[#fef7e9] shadow rounded-xl p-6">
            <h3 class="text-lg font-semibold mb-4">Latest Projects</h3>

            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="py-2 text-left">Project</th>
                        <th class="py-2 text-left">Client</th>
                        <th class="py-2 text-right">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($latestProjects as $p)
                    <tr class="border-b">
                        <td class="py-2">{{ $p->name }}</td>
                        <td class="py-2">{{ $p->customer->name }}</td>
                        <td class="py-2 text-right">
                            <span class="px-2 py-1 rounded bg-gray-100 text-gray-700 text-xs">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Recent Quotations -->
        <div class="bg-[#fef7e9] shadow rounded-xl p-6">
            <h3 class="text-lg font-semibold mb-4">Latest Quotations</h3>

            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="py-2 text-left">Number</th>
                        <th class="py-2 text-left">Project</th>
                        <th class="py-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($latestQuotations as $q)
                    <tr class="border-b">
                        <td class="py-2">{{ $q->number }}</td>

                        <td class="py-2 text-right">EGP {{ number_format($q->total, 0) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    /* -------------------------
       SALES CHART (Line)
    -------------------------- */

    const salesChart = document.getElementById('sales_chart');

    new Chart(salesChart, {
        type: 'line',
        data: {
            labels: ["30d ago", "20d", "10d", "5d", "Today"],
            datasets: [{
                label: 'Sales (EGP)',
                data: @json($salesData),



                borderWidth: 3,
                borderColor: "#553527",
                backgroundColor: "rgba(85, 53, 39, 0.1)",
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });


    /* -------------------------
       LEAD SOURCES DOUGHNUT
    -------------------------- */

    const leadSources = @json($leadSources);

    new Chart(document.getElementById('lead_chart'), {
        type: 'doughnut',
        data: {
            labels: leadSources.map(item => item.source ?? 'Unknown'),
            datasets: [{
                data: leadSources.map(item => item.total),
                backgroundColor: [
                    "#553527",
                    "#8B5E3B",
                    "#C29D7F",
                    "#E6CDB9",
                    "#A1866F"
                ]
            }]
        },
        options: {
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
<script>
    console.log("LEAD SOURCES RAW:", @json($leadSources));
</script>
@endsection