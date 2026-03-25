@extends('layouts.app')

@section('content')
<div class="py-8 max-w-5xl mx-auto px-4">
    <h1 class="text-2xl font-bold mb-6">New Center Distribution</h1>

    <form method="POST" action="{{ route('center-distributions.store') }}">
        @csrf

        <div class="bg-white rounded shadow p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block mb-2 font-medium">Date</label>
                    <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block mb-2 font-medium">Center</label>
                    <input type="text" name="center" value="{{ old('center') }}" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block mb-2 font-medium">Item</label>
                    <input type="text" name="item" value="{{ old('item') }}" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block mb-2 font-medium">Quantity</label>
                    <input type="number" step="0.01" name="quantity" value="{{ old('quantity') }}" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block mb-2 font-medium">Size</label>
                    <input type="text" name="size" value="{{ old('size') }}" class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-2 font-medium">Organization</label>
                    <input type="text" name="organization" value="{{ old('organization') }}" class="w-full border rounded p-2">
                </div>
            </div>

            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded">
                Save
            </button>
        </div>
    </form>
</div>
@endsection