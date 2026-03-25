@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-2xl font-bold mb-6">New Stock In</h1>

        @if(session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('stock-ins.store') }}">
            @csrf

            <div class="bg-white p-6 rounded shadow mb-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block mb-2 font-medium">Date</label>
                        <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}" class="w-full border rounded p-2" required>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Source</label>
                        <input type="text" name="source" value="{{ old('source') }}" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Received By</label>
                        <input type="text" name="received_by" value="{{ old('received_by') }}" class="w-full border rounded p-2">
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded shadow">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-lg">Items</h2>
                    <button type="button" onclick="addRow()" class="bg-indigo-600 text-white px-4 py-2 rounded">
                        + Add Row
                    </button>
                </div>

                <div id="items-container" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-6 gap-3 item-row border rounded p-4">
                        <div>
                            <label class="block text-sm mb-1">Item</label>
                            <input type="number" name="items[0][item_number]" class="w-full border rounded p-2 item-number bg-gray-100" value="1" readonly>
                        </div>

                        <div>
                            <label class="block text-sm mb-1">Item Description</label>
                            <input type="text" name="items[0][item_description]" class="w-full border rounded p-2" required>
                        </div>

                        <div>
                            <label class="block text-sm mb-1">Unit of Measure</label>
                            <input type="text" name="items[0][unit_of_measure]" class="w-full border rounded p-2">
                        </div>

                        <div>
                            <label class="block text-sm mb-1">Quantity</label>
                            <input type="number" step="0.01" name="items[0][quantity_ordered]" class="w-full border rounded p-2" required>
                        </div>

                        <div>
                            <label class="block text-sm mb-1">Notes</label>
                            <input type="text" name="items[0][notes]" class="w-full border rounded p-2" placeholder="Optional">
                        </div>

                        <div class="flex items-end">
                            <button type="button" onclick="removeRow(this)" class="bg-red-500 text-white px-3 py-2 rounded w-full">
                                Remove
                            </button>
                        </div>
                    </div>
                </div>

                <p class="text-sm text-gray-500 mt-4">
                    Item number is generated automatically.
                </p>
            </div>

            <button class="mt-6 bg-green-600 text-white px-6 py-2 rounded">
                Save Stock In
            </button>
        </form>
    </div>
</div>

<script>
let index = 1;

function addRow() {
    const container = document.getElementById('items-container');
    const itemNumber = document.querySelectorAll('.item-row').length + 1;

    const row = `
        <div class="grid grid-cols-1 md:grid-cols-6 gap-3 item-row border rounded p-4">
            <div>
                <label class="block text-sm mb-1">Item</label>
                <input type="number" name="items[${index}][item_number]" class="w-full border rounded p-2 item-number bg-gray-100" value="${itemNumber}" readonly>
            </div>

            <div>
                <label class="block text-sm mb-1">Item Description</label>
                <input type="text" name="items[${index}][item_description]" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block text-sm mb-1">Unit of Measure</label>
                <input type="text" name="items[${index}][unit_of_measure]" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block text-sm mb-1">Quantity</label>
                <input type="number" step="0.01" name="items[${index}][quantity_ordered]" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block text-sm mb-1">Notes</label>
                <input type="text" name="items[${index}][notes]" class="w-full border rounded p-2" placeholder="Optional">
            </div>

            <div class="flex items-end">
                <button type="button" onclick="removeRow(this)" class="bg-red-500 text-white px-3 py-2 rounded w-full">
                    Remove
                </button>
            </div>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', row);
    index++;
    renumberRows();
}

function removeRow(button) {
    const rows = document.querySelectorAll('.item-row');
    if (rows.length > 1) {
        button.closest('.item-row').remove();
        renumberRows();
    }
}

function renumberRows() {
    const rows = document.querySelectorAll('.item-row');

    rows.forEach((row, i) => {
        const numberInput = row.querySelector('.item-number');
        if (numberInput) {
            numberInput.value = i + 1;
        }
    });
}
</script>
@endsection