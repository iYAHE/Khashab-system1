@extends('layouts.erp')

@section('content')
<div class="p-6">

    <h1 class="text-2xl text-[#553527] font-bold mb-4">Projects</h1>

    <a href="{{ route('projects.create') }}"
        class="px-4 py-2 bg-[#553527] text-white rounded-lg inline-block mb-4">+ Add Project</a>

    <table class="w-full bg-white shadow rounded-lg">
        <thead>
            <tr class="border-b">
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Client</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Delivery</th>
                <th class="p-3 text-right">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($projects as $p)
            <tr class="border-b">
                <td class="p-3">{{ $p->name }}</td>
                <td class="p-3">{{ $p->customer->name }}</td>
                <td class="p-3">{{ ucfirst($p->status) }}</td>
                <td class="p-3">{{ $p->expected_delivery_date }}</td>

                <td class="p-3 text-right space-x-2">
                    <a href="{{ route('projects.show', $p) }}" class="text-gray-600">View</a>
                    <a href="{{ route('projects.edit', $p) }}" class="text-blue-600">Edit</a>

                    <form action="{{ route('projects.destroy', $p) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button class="text-red-600"
                            onclick="return confirm('Delete project?')">
                            Delete
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $projects->links() }}
    </div>

</div>
@endsection