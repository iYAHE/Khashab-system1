@extends('layouts.erp')

@section('content')
<h1 class="text-2xl font-bold mb-6">Edit Quotation</h1>

<form method="POST" action="{{ route('quotations.update', $quotation->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block font-semibold mb-1">Terms</label>
        <textarea name="terms" rows="6"
            class="w-full border rounded-lg px-3 py-2">{{ $quotation->terms }}</textarea>
    </div>

    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg">
        Save Changes
    </button>
</form>
@endsection