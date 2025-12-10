@extends('layouts.erp')

@section('content')
<div class="p-6">

    <h1 class="text-2xl text-[#553527] font-bold mb-4">Project Details</h1>

    <div class="bg-white shadow rounded-lg p-6">

        <p><strong>Client:</strong> {{ $project->customer->name }}</p>
        <p><strong>Project Date:</strong> {{ $project->project_date }}</p>
        <p><strong>Status:</strong> {{ \App\Models\Project::STATUSES[$project->status] }}</p>
        <p><strong>Delivery:</strong> {{ $project->expected_delivery_date }}</p>
        <p><strong>Channel:</strong> {{ $project->channel }}</p>

        <p><strong>Estimated Budget:</strong> EGP {{ number_format($project->estimated_budget, 0) }}</p>

        <!-- NEW TOTAL COST FIELD -->
        <p><strong>Total Cost:</strong> EGP {{ number_format($project->total_cost, 0) }}</p>

        <p class="mt-4"><strong>Requirements:</strong></p>
        <p>{{ $project->requirements }}</p>

    </div>

</div>
@endsection