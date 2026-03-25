@extends('layouts.app')

@section('content')
<div class="py-8 max-w-5xl mx-auto px-4">
    <h1 class="text-2xl font-bold mb-6">Center Distribution Details</h1>

    <div class="bg-white rounded shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <p class="text-sm text-gray-500">Date</p>
                <p class="font-semibold">{{ $centerDistribution->date }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Center</p>
                <p class="font-semibold">{{ $centerDistribution->center }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Item</p>
                <p class="font-semibold">{{ $centerDistribution->item }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Quantity</p>
                <p class="font-semibold">{{ $centerDistribution->quantity }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Size</p>
                <p class="font-semibold">{{ $centerDistribution->size ?: '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Organization</p>
                <p class="font-semibold">{{ $centerDistribution->organization ?: '-' }}</p>
            </div>
        </div>

        <a href="{{ route('center-distributions.index') }}" class="inline-block mt-6 px-4 py-2 bg-gray-200 rounded">
            Back
        </a>
    </div>
</div>
@endsection