@extends('layouts.erp')

@section('content')
<h1 class="text-2xl font-bold mb-6">Add Client</h1>

<form action="{{ route('customers.store') }}" method="POST" class="bg-white p-6 shadow rounded-lg">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
            <label class="block mb-1">Name *</label>
            <input type="text" name="name" class="border rounded w-full px-3 py-2" required>
        </div>

        <div>
            <label class="block mb-1">Phone</label>
            <input type="text" name="phone" class="border rounded w-full px-3 py-2">
        </div>

        <div>
            <label class="block mb-1">Alternative Phone</label>
            <input type="text" name="phone_alt" class="border rounded w-full px-3 py-2">
        </div>

        <div>
            <label class="block mb-1">Email</label>
            <input type="email" name="email" class="border rounded w-full px-3 py-2">
        </div>

        <div>
            <label class="block mb-1">City</label>
            <input type="text" name="city" class="border rounded w-full px-3 py-2">
        </div>

        <div>
            <label class="block mb-1">Area</label>
            <input type="text" name="area" class="border rounded w-full px-3 py-2">
        </div>

        <div class="md:col-span-2">
            <label class="block mb-1">Address</label>
            <input type="text" name="address" class="border rounded w-full px-3 py-2">
        </div>

        <div>
            <label class="block mb-1">Lead Source</label>
            <select name="source" class="border rounded w-full px-3 py-2">
                <option value="">Select Source</option>
                <option value="instagram">Instagram</option>
                <option value="facebook">Facebook</option>
                <option value="whatsapp">WhatsApp</option>
                <option value="website">Website</option>
                <option value="referral">Referral</option>
                <option value="walk-in">Walk-in</option>
                <option value="ads">Ads</option>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block mb-1">Notes</label>
            <textarea name="notes" rows="3" class="border rounded w-full px-3 py-2"></textarea>
        </div>

    </div>

    <button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</form>
@endsection