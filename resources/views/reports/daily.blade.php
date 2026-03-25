@extends('layouts.app')

@section('content')
<div class="py-8 max-w-7xl mx-auto px-4">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold">Daily / Period Report</h1>

       <div class="flex gap-2">
    <a href="{{ route('stock-ins.excel') }}" class="bg-green-600 text-white px-4 py-2 rounded">Export Excel</a>
    <a href="{{ route('stock-ins.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded">Export PDF</a>
</div>
    </div>
<div class="py-8 max-w-7xl mx-auto px-4">
    <h1 class="text-2xl font-bold mb-6">Daily / Period Report</h1>

    <form method="GET" action="{{ route('reports.daily') }}" class="bg-white p-4 rounded shadow mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Date From</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Date To</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="w-full border rounded p-2">
            </div>
        </div>

        <div class="mt-4 flex gap-2">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">
                Filter
            </button>

            <a href="{{ route('reports.daily') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded">
                Reset
            </a>
        </div>
    </form>

    <div class="bg-white p-4 rounded shadow mb-6 overflow-x-auto">
        <h2 class="font-bold mb-3">Stock In</h2>

        <table class="w-full min-w-[1100px]">
            <thead>
                <tr class="border-b text-left">
                    <th class="py-2 px-2">Date</th>
                    <th class="py-2 px-2">Source</th>
                    <th class="py-2 px-2">Received By</th>
                    <th class="py-2 px-2">Item</th>
                    <th class="py-2 px-2">Item Description</th>
                    <th class="py-2 px-2">Unit of Measure</th>
                    <th class="py-2 px-2">Quantity of Measure</th>
                    <th class="py-2 px-2">Quantity Ordered</th>
                    <th class="py-2 px-2">Total</th>
                    <th class="py-2 px-2">Notes</th>
                </tr>
            </thead>
            <tbody>
                @php $totalIn = 0; @endphp

                @forelse($stockIns as $entry)
                    @foreach($entry->items as $item)
                        <tr class="border-b">
                            <td class="py-2 px-2">{{ $entry->date }}</td>
                            <td class="py-2 px-2">{{ $entry->source ?: '-' }}</td>
                            <td class="py-2 px-2">{{ $entry->received_by ?: '-' }}</td>
                            <td class="py-2 px-2">{{ $item->item_number ?: '-' }}</td>
                            <td class="py-2 px-2">{{ $item->item_description ?: '-' }}</td>
                            <td class="py-2 px-2">{{ $item->unit_of_measure ?: '-' }}</td>
                            <td class="py-2 px-2">{{ $item->quantity_of_measure ?: '-' }}</td>
                            <td class="py-2 px-2">{{ $item->quantity_ordered ?: '-' }}</td>
                            <td class="py-2 px-2">{{ $item->total ?: '-' }}</td>
                            <td class="py-2 px-2">{{ $item->notes ?: '-' }}</td>
                        </tr>
                        @php $totalIn += $item->total; @endphp
                    @endforeach
                @empty
                    <tr>
                        <td colspan="10" class="py-4 text-center text-gray-500">No stock in records found.</td>
                    </tr>
                @endforelse

                <tr class="font-bold">
                    <td colspan="8" class="py-2 px-2">Total In</td>
                    <td class="py-2 px-2">{{ $totalIn }}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="bg-white p-4 rounded shadow mb-6 overflow-x-auto">
        <h2 class="font-bold mb-3">Stock Out</h2>

        <table class="w-full min-w-[1000px]">
            <thead>
                <tr class="border-b text-left">
                    <th class="py-2 px-2">Date</th>
                    <th class="py-2 px-2">Received By</th>
                    <th class="py-2 px-2">Item</th>
                    <th class="py-2 px-2">Item Description</th>
                    <th class="py-2 px-2">Unit of Measure</th>
                    <th class="py-2 px-2">Quantity of Measure</th>
                    <th class="py-2 px-2">Quantity Ordered</th>
                    <th class="py-2 px-2">Total</th>
                    <th class="py-2 px-2">Notes</th>
                </tr>
            </thead>
            <tbody>
                @php $totalOut = 0; @endphp

                @forelse($stockOuts as $entry)
                    @foreach($entry->items as $item)
                        <tr class="border-b">
                            <td class="py-2 px-2">{{ $entry->date }}</td>
                            <td class="py-2 px-2">{{ $entry->received_by ?: '-' }}</td>
                            <td class="py-2 px-2">{{ $item->item_number ?: '-' }}</td>
                            <td class="py-2 px-2">{{ $item->item_description ?: '-' }}</td>
                            <td class="py-2 px-2">{{ $item->unit_of_measure ?: '-' }}</td>
                            <td class="py-2 px-2">{{ $item->quantity_of_measure ?: '-' }}</td>
                            <td class="py-2 px-2">{{ $item->quantity_ordered ?: '-' }}</td>
                            <td class="py-2 px-2">{{ $item->total ?: '-' }}</td>
                            <td class="py-2 px-2">{{ $item->notes ?: '-' }}</td>
                        </tr>
                        @php $totalOut += $item->total; @endphp
                    @endforeach
                @empty
                    <tr>
                        <td colspan="9" class="py-4 text-center text-gray-500">No stock out records found.</td>
                    </tr>
                @endforelse

                <tr class="font-bold">
                    <td colspan="7" class="py-2 px-2">Total Out</td>
                    <td class="py-2 px-2">{{ $totalOut }}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="bg-white p-4 rounded shadow overflow-x-auto">
        <h2 class="font-bold mb-3">Remaining Stock</h2>

        <table class="w-full min-w-[600px]">
            <thead>
                <tr class="border-b text-left">
                    <th class="py-2 px-2">Item Description</th>
                    <th class="py-2 px-2">Unit</th>
                    <th class="py-2 px-2">Total In</th>
                    <th class="py-2 px-2">Total Out</th>
                    <th class="py-2 px-2">Remaining</th>
                </tr>
            </thead>
            <tbody>
                @forelse($balances as $balance)
                    <tr class="border-b">
                        <td class="py-2 px-2">{{ $balance['item_description'] }}</td>
                        <td class="py-2 px-2">{{ $balance['unit_of_measure'] ?: '-' }}</td>
                        <td class="py-2 px-2">{{ $balance['total_in'] }}</td>
                        <td class="py-2 px-2">{{ $balance['total_out'] }}</td>
                        <td class="py-2 px-2 font-bold">{{ $balance['remaining'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-gray-500">No balance data found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="bg-white p-4 rounded shadow mt-6 overflow-x-auto">
    <h2 class="font-bold mb-3">Center Distributions</h2>

    <table class="w-full min-w-[800px]">
        <thead>
            <tr class="border-b text-left">
                <th class="py-2 px-2">Date</th>
                <th class="py-2 px-2">Center</th>
                <th class="py-2 px-2">Item</th>
                <th class="py-2 px-2">Quantity</th>
                <th class="py-2 px-2">Size</th>
                <th class="py-2 px-2">Organization</th>
            </tr>
        </thead>
        <tbody>
            @php $totalCenter = 0; @endphp

            @forelse($centerDistributions as $row)
                <tr class="border-b">
                    <td class="py-2 px-2">{{ $row->date }}</td>
                    <td class="py-2 px-2">{{ $row->center }}</td>
                    <td class="py-2 px-2">{{ $row->item }}</td>
                    <td class="py-2 px-2">{{ $row->quantity }}</td>
                    <td class="py-2 px-2">{{ $row->size ?: '-' }}</td>
                    <td class="py-2 px-2">{{ $row->organization ?: '-' }}</td>
                </tr>

                @php $totalCenter += $row->quantity; @endphp
            @empty
                <tr>
                    <td colspan="6" class="py-4 text-center text-gray-500">
                        No center distribution records found.
                    </td>
                </tr>
            @endforelse

            <tr class="font-bold">
                <td colspan="3" class="py-2 px-2">Total Distributed</td>
                <td class="py-2 px-2">{{ $totalCenter }}</td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>
</div>
</div>
@endsection