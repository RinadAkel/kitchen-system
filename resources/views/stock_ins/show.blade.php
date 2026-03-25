@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-2xl font-bold mb-6">Stock In Details</h1>

        <div class="bg-white p-6 rounded shadow mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Date</p>
                    <p class="font-semibold">{{ $stockIn->date }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Source</p>
                    <p class="font-semibold">{{ $stockIn->source ?: '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Received By</p>
                    <p class="font-semibold">{{ $stockIn->received_by ?: '-' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded shadow p-4 overflow-x-auto">
            <table class="w-full min-w-[1000px]">
                <thead>
                    <tr class="border-b text-left">
                        <th class="py-3 px-2">Item</th>
                        <th class="py-3 px-2">Item Description</th>
                        <th class="py-3 px-2">Unit of Measure</th>
                        <th class="py-3 px-2">Quantity of Measure</th>
                        <th class="py-3 px-2">Quantity Ordered</th>
                        <th class="py-3 px-2">Total</th>
                        <th class="py-3 px-2">Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stockIn->items as $item)
                        <tr class="border-b">
                            <td class="py-3 px-2">{{ $item->item_number ?: '-' }}</td>
                            <td class="py-3 px-2">{{ $item->item_description ?: '-' }}</td>
                            <td class="py-3 px-2">{{ $item->unit_of_measure ?: '-' }}</td>
                            <td class="py-3 px-2">{{ $item->quantity_of_measure ?: '-' }}</td>
                            <td class="py-3 px-2">{{ $item->quantity_ordered ?: '-' }}</td>
                            <td class="py-3 px-2 font-semibold">{{ $item->total ?: '-' }}</td>
                            <td class="py-3 px-2">{{ $item->notes ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <a href="{{ route('stock-ins.index') }}" class="inline-block mt-6 px-4 py-2 bg-gray-200 rounded">
            Back
        </a>
    </div>
</div>
@endsection