@extends('layouts.app')

@section('content')
<div class="py-8 max-w-7xl mx-auto px-4">
    <div class="flex justify-between mb-6">
        <h1 class="text-2xl font-bold">Center Distributions</h1>

        <a href="{{ route('center-distributions.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white rounded">
            + New Entry
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded shadow p-4 overflow-x-auto">
        <table class="w-full min-w-[900px]">
            <thead>
                <tr class="border-b text-left">
                    <th class="py-3 px-2">Date</th>
                    <th class="py-3 px-2">Center</th>
                    <th class="py-3 px-2">Item</th>
                    <th class="py-3 px-2">Quantity</th>
                    <th class="py-3 px-2">Size</th>
                    <th class="py-3 px-2">Organization</th>
                    <th class="py-3 px-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($centerDistributions as $entry)
                    <tr class="border-b">
                        <td class="py-3 px-2">{{ $entry->date }}</td>
                        <td class="py-3 px-2">{{ $entry->center }}</td>
                        <td class="py-3 px-2">{{ $entry->item }}</td>
                        <td class="py-3 px-2">{{ $entry->quantity }}</td>
                        <td class="py-3 px-2">{{ $entry->size ?: '-' }}</td>
                        <td class="py-3 px-2">{{ $entry->organization ?: '-' }}</td>
                        <td class="py-3 px-2">
                            <div class="flex gap-3">
                                <a href="{{ route('center-distributions.show', $entry) }}" class="text-blue-600">View</a>
                                <a href="{{ route('center-distributions.edit', $entry) }}" class="text-amber-600">Edit</a>

                                <form method="POST" action="{{ route('center-distributions.destroy', $entry) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-4 text-center text-gray-500">
                            No center distribution entries found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection