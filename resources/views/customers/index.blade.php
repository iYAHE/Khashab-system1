@extends('layouts.erp')

@section('content')
<h1 class="text-2xl font-bold mb-6">Clients</h1>

<!-- Search + Add -->
<div class="flex justify-between mb-4">
    <form method="GET" class="flex">
        <input type="text" name="search" value="{{ $search }}"
            placeholder="Search name or phone"
            class="border bg-[#fef7e9] rounded-lg px-3 py-2 w-64">
        <button class="ml-2 bg-[#553527] text-white px-4 py-2 rounded-lg">Search</button>
    </form>

    <a href="{{ route('customers.create') }}"
        class="bg-[#553527] text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Add Client
    </a>
</div>

<!-- Table -->
<div class="bg-[#fef7e9] shadow rounded-lg p-6">
    <table class="w-full">
        <thead>
            <tr class="border-b">
                <th class="text-left py-2">Name</th>
                <th class="text-left py-2">Phone</th>
                <th class="text-left py-2">Area</th>
                <th class="text-right py-2">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($customers as $c)
            <tr class="border-b">
                <td class="py-2">{{ $c->name }}</td>
                <td class="py-2">{{ $c->phone }}</td>
                <td class="py-2">{{ $c->area }}</td>


                <td class="py-2 text-right space-x-2">
                    <!-- View Button -->
                    <button
                        onclick="openCustomerModal({{ $c->id }})"
                        class="bg-[#553527] text-white px-3 py-1 rounded-md text-sm hover:bg-gray-700">
                        View
                    </button>

                    <!-- Update Button -->
                    <a href="{{ route('customers.edit', $c->id) }}"
                        class="inline-block bg-[#553527] text-white px-3 py-1 rounded-md text-sm hover:bg-blue-700">
                        Update
                    </a>

                    <!-- Delete Button -->
                    <form method="POST"
                        action="{{ route('customers.destroy', $c->id) }}"
                        class="inline">
                        @csrf
                        @method('DELETE')

                        <button class="bg-red-600 text-white px-3 py-1 rounded-md text-sm hover:bg-red-700"
                            onclick="return confirm('Delete this customer?')">
                            Delete
                        </button>
                    </form>

                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $customers->links() }}
    </div>

</div>
<!-- Customer Modal -->
<div id="customerModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-lg rounded-lg shadow-lg p-6 relative">

        <!-- Close Button -->
        <button onclick="closeCustomerModal()" class="absolute top-3 right-3 text-gray-500 hover:text-black">
            ✕
        </button>

        <h2 class="text-xl font-bold mb-4">Customer Details</h2>

        <div id="customerDetails" class="space-y-2 text-gray-700">
            <!-- Content Loaded by JavaScript -->
        </div>

    </div>
</div>

@endsection
@section('scripts')
<script>
    function openCustomerModal(id) {
        fetch(`/customers/${id}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('customerDetails').innerHTML = `
                    <p><strong>Name:</strong> ${data.name ?? ''}</p>
                    <p><strong>Phone:</strong> ${data.phone ?? ''}</p>
                    <p><strong>Phone (Alt):</strong> ${data.phone_alt ?? ''}</p>
                    <p><strong>Email:</strong> ${data.email ?? ''}</p>
                    <p><strong>City:</strong> ${data.city ?? ''}</p>
                    <p><strong>Area:</strong> ${data.area ?? ''}</p>
                    <p><strong>Address:</strong> ${data.address ?? ''}</p>
                    <p><strong>Source:</strong> ${data.source ?? ''}</p>
                    <p><strong>Notes:</strong> ${data.notes ?? ''}</p>
                `;

                document.getElementById('customerModal').classList.remove('hidden');
                document.getElementById('customerModal').classList.add('flex');
            });
    }

    function closeCustomerModal() {
        document.getElementById('customerModal').classList.add('hidden');
        document.getElementById('customerModal').classList.remove('flex');
    }
</script>
@endsection