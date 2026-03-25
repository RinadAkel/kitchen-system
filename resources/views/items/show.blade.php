@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-xl border border-gray-200">
            <div class="px-6 py-5 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-gray-800">Item Details</h1>
                <p class="text-sm text-gray-500 mt-1">View item information</p>
            </div>

            <div class="p-6 space-y-4">
                <div>
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="text-base font-semibold text-gray-800">{{ $item->name }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Category</p>
                    <p class="text-base font-semibold text-gray-800">{{ $item->category ?: '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Unit</p>
                    <p class="text-base font-semibold text-gray-800">{{ $item->unit }}</p>
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <a href="{{ route('items.edit', $item) }}"
                        class="inline-flex items-center px-4 py-2 bg-amber-500 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-600">
                        Edit
                    </a>

                    <a href="{{ route('items.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                        Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection