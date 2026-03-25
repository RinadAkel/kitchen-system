@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-2xl font-bold mb-6">New Stock Out</h1>

        <form method="POST" action="{{ route('stock-outs.store') }}">
            @csrf

            <div class="bg-white p-6 rounded shadow mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-2 font-medium">Date</label>
                        <input type="date" name="date" value="{{ now()->toDateString() }}" class="w-full border rounded p-2" required>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Received By</label>
                        <input type="text" name="received_by" class="w-full border rounded p-2">
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded shadow">
                <div class="flex justify-between mb-4">
                    <h2 class="font-bold text-lg">Items</h2>

                    <button type="button" onclick="addRow()" class="bg-indigo-600 text-white px-4 py-2 rounded">
                        + Add Row
                    </button>
                </div>

                <div id="items-container" class="space-y-4">

                    <!-- FIRST ROW -->
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-3 item-row border rounded p-4">
                        
                        <!-- ITEM NUMBER -->
                        <div>
                            <label class="text-sm">Item</label>
                            <input type="number" value="1" class="w-full border p-2 bg-gray-100 item-number" readonly>
                        </div>

                        <!-- SELECT -->
                        <div>
                            <label class="text-sm">Item Name</label>
                            <select name="items[0][item_id]" class="w-full border p-2 item-select" required>
                                <option value="">Select item</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}"
                                        data-available="{{ $item->available_total }}">
                                        {{ $item->name }} ({{ $item->available_total }} available)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- AVAILABLE -->
                        <div>
                            <label class="text-sm">Available</label>
                            <input type="text" class="w-full border p-2 available-field bg-gray-100" readonly>
                        </div>

                        <!-- QUANTITY -->
                        <div>
                            <label class="text-sm">Quantity</label>
                            <input type="number" step="0.01" name="items[0][quantity_ordered]" class="w-full border p-2" required>
                        </div>

                        <!-- REMOVE -->
                        <div class="flex items-end">
                            <button type="button" onclick="removeRow(this)" class="bg-red-500 text-white px-3 py-2 rounded w-full">
                                Remove
                            </button>
                        </div>
                    </div>

                </div>

                <p class="text-sm text-gray-500 mt-4">
                    Items are selected from available stock.
                </p>
            </div>

            <button class="mt-6 bg-green-600 text-white px-6 py-2 rounded">
                Save Stock Out
            </button>
        </form>
    </div>
</div>

<script>
let index = 1;

function addRow() {
    const container = document.getElementById('items-container');
    const number = document.querySelectorAll('.item-row').length + 1;

    const row = `
    <div class="grid grid-cols-1 md:grid-cols-5 gap-3 item-row border rounded p-4">
        
        <div>
            <label class="text-sm">Item</label>
            <input type="number" value="${number}" class="w-full border p-2 bg-gray-100 item-number" readonly>
        </div>

        <div>
            <label class="text-sm">Item Name</label>
            <select name="items[${index}][item_id]" class="w-full border p-2 item-select" required>
                <option value="">Select item</option>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" data-available="{{ $item->available_total }}">
                        {{ $item->name }} ({{ $item->available_total }} available)
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-sm">Available</label>
            <input type="text" class="w-full border p-2 available-field bg-gray-100" readonly>
        </div>

        <div>
            <label class="text-sm">Quantity</label>
            <input type="number" step="0.01" name="items[${index}][quantity_ordered]" class="w-full border p-2" required>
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
    bindSelectEvents();
    renumber();
}

function removeRow(btn) {
    if (document.querySelectorAll('.item-row').length > 1) {
        btn.closest('.item-row').remove();
        renumber();
    }
}

function renumber() {
    document.querySelectorAll('.item-number').forEach((el, i) => {
        el.value = i + 1;
    });
}

function bindSelectEvents() {
    document.querySelectorAll('.item-select').forEach(select => {
        select.onchange = function () {
            const available = this.selectedOptions[0].dataset.available;
            this.closest('.item-row').querySelector('.available-field').value = available || '';
        };
    });
}

bindSelectEvents();
</script>
@endsection