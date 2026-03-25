@extends('layouts.app')

@section('content')
<div class="py-8 max-w-7xl mx-auto px-4">
    <div class="flex justify-between mb-6">
        <h1 class="text-2xl font-bold">Stock Out</h1>

        <a href="{{ route('stock-outs.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white rounded">
            + New Distribution
        </a>
     
    </div>
<div class="flex gap-2">
    <a href="{{ route('stock-outs.excel') }}" class="bg-green-600 text-white px-4 py-2 rounded">Export Excel</a>
    <a href="{{ route('stock-outs.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded">Export PDF</a>
</div>
    <form method="GET" action="{{ route('stock-outs.index') }}" class="bg-white rounded shadow p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm mb-1">Date From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block text-sm mb-1">Date To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full border rounded p-2">
            </div>

            <div class="relative filter-dropdown">
                <label class="block text-sm mb-1">Received By</label>
                <button type="button" class="w-full border rounded p-2 text-left bg-white dropdown-toggle">
                    Select Names
                </button>

                <div class="hidden absolute z-20 mt-2 w-full bg-white border rounded shadow p-3 max-h-56 overflow-auto dropdown-menu">
                    @foreach($availableReceivedBys as $value)
                        <label class="flex items-center gap-2 mb-2">
                            <input type="checkbox" name="received_bys[]" value="{{ $value }}"
                                {{ in_array($value, request('received_bys', [])) ? 'checked' : '' }}>
                            <span>{{ $value }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="relative filter-dropdown">
                <label class="block text-sm mb-1">Item</label>
                <button type="button" class="w-full border rounded p-2 text-left bg-white dropdown-toggle">
                    Select Items
                </button>

                <div class="hidden absolute z-20 mt-2 w-full bg-white border rounded shadow p-3 max-h-56 overflow-auto dropdown-menu">
                    @foreach($availableItemDescriptions as $value)
                        <label class="flex items-center gap-2 mb-2">
                            <input type="checkbox" name="item_descriptions[]" value="{{ $value }}"
                                {{ in_array($value, request('item_descriptions', [])) ? 'checked' : '' }}>
                            <span>{{ $value }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-4 flex gap-2">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Filter</button>
            <a href="{{ route('stock-outs.index') }}" class="bg-gray-200 px-4 py-2 rounded">Reset</a>
        </div>
    </form>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded shadow p-4 overflow-x-auto">
        <table class="w-full min-w-[1100px]">
            <thead>
                <tr class="border-b text-left">
                    <th class="py-3 px-2">Date</th>
                    <th class="py-3 px-2">Received By</th>
                    <th class="py-3 px-2">Item</th>
                    <th class="py-3 px-2">Item Description</th>
                    <th class="py-3 px-2">Unit of Measure</th>
                    <th class="py-3 px-2">Quantity</th>
                    <th class="py-3 px-2">Total</th>
                    <th class="py-3 px-2">Notes</th>
                    <th class="py-3 px-2">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($stockOuts as $entry)
                    @foreach($entry->items as $index => $item)
                        <tr class="border-b align-top">
                            <td class="py-3 px-2">{{ $entry->date }}</td>
                            <td class="py-3 px-2">{{ $entry->received_by ?: '-' }}</td>
                            <td class="py-3 px-2">{{ $item->item_number ?: '-' }}</td>
                            <td class="py-3 px-2">{{ $item->item_description ?: '-' }}</td>
                            <td class="py-3 px-2">{{ $item->unit_of_measure ?: '-' }}</td>
                            <td class="py-3 px-2">{{ $item->quantity_ordered ?: '-' }}</td>
                            <td class="py-3 px-2 font-semibold">{{ $item->total ?: '-' }}</td>
                            <td class="py-3 px-2">{{ $item->notes ?: '-' }}</td>
                            <td class="py-3 px-2">
                                @if($index === 0)
                                    <div class="flex gap-3">
                                        <a href="{{ route('stock-outs.show', $entry) }}" class="text-blue-600">View</a>

                                        <form method="POST" action="{{ route('stock-outs.destroy', $entry) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600">Delete</button>
                                            <a href="{{ route('stock-ins.edit', $entry->id) }}" class="text-yellow-600">
    Edit
</a>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="9" class="py-4 text-center text-gray-500">
                            No stock out entries found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('click', function (e) {
    document.querySelectorAll('.filter-dropdown').forEach(drop => {
        const btn = drop.querySelector('.dropdown-toggle');
        const menu = drop.querySelector('.dropdown-menu');

        if (btn.contains(e.target)) {
            document.querySelectorAll('.dropdown-menu').forEach(m => {
                if (m !== menu) m.classList.add('hidden');
            });
            menu.classList.toggle('hidden');
        } else if (!menu.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });
});
</script>
@endsection