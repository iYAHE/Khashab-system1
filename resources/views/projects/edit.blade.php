@extends('layouts.erp')

@section('content')
<div class="p-6">

    <h1 class="text-2xl text-[#553527] font-bold mb-4">Edit Project</h1>

    <form method="POST" action="{{ route('projects.update', $project) }}">
        @csrf
        @method('PUT')

        <label>Client</label>
        <select name="customer_id" class="border rounded-lg w-full mb-3 p-2">
            @foreach($customers as $c)
            <option value="{{ $c->id }}" @selected($project->customer_id == $c->id)>
                {{ $c->name }}
            </option>
            @endforeach
        </select>

        <label>Project Name</label>
        <input name="name" value="{{ $project->name }}" class="border rounded-lg w-full mb-3 p-2" required>

        <div class="mb-4">
            <label class="block font-medium">Project Date</label>
            <input type="date" name="project_date" value="{{ $project->project_date }}" class="border rounded-lg px-3 py-2 w-full">
        </div>

        <div class="mb-4">
            <label class="block font-medium">Status</label>
            <select name="status" class="border rounded-lg px-3 py-2 w-full">
                @foreach(\App\Models\Project::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected($project->status == $value)>
                    {{ $label }}
                </option>
                @endforeach
            </select>
        </div>

        <label>Expected Delivery Date</label>
        <input type="date" name="expected_delivery_date" value="{{ $project->expected_delivery_date }}" class="border rounded-lg w-full mb-3 p-2">

        <label>Channel</label>
        <input name="channel" value="{{ $project->channel }}" class="border rounded-lg w-full mb-3 p-2">

        <label>Estimated Budget (EGP)</label>
        <input type="number" step="0.01" name="estimated_budget" value="{{ $project->estimated_budget }}" class="border rounded-lg w-full mb-3 p-2">

        <!-- NEW TOTAL COST FIELD -->
        <label>Total Cost (EGP)</label>
        <input type="number" step="0.01" name="total_cost" value="{{ $project->total_cost }}" class="border rounded-lg w-full mb-3 p-2">

        <label>Requirements</label>
        <textarea name="requirements" class="border rounded-lg w-full mb-3 p-2">{{ $project->requirements }}</textarea>

        <button class="px-4 py-2 bg-[#553527] text-white rounded-lg">Update Project</button>
    </form>

</div>
@endsection