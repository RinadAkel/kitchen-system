@extends('layouts.app')

@section('content')
<div class="py-8 max-w-7xl mx-auto px-4">
    <h1 class="text-2xl font-bold mb-6">Edit Stock In</h1>

    <form method="POST" action="{{ route('stock-ins.update', $stockIn->id) }}">
        @csrf
        @method('PUT')

        <div class="bg-white p-6 rounded shadow mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input type="date" name="date" value="{{ $stockIn->date }}" class="border p-2 rounded">
                <input type="text" name="source" value="{{ $stockIn->source }}" placeholder="Source" class="border p-2 rounded">
                <input type="text" name="received_by" value="{{ $stockIn->received_by }}" placeholder="Received By" class="border p-2 rounded">
            </div>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <div class="flex justify-between mb-4">
                <h2 class="font-bold">Items</h2>
                <button type="button" onclick="addRow()" class="bg-indigo-600 text-white px-4 py-2 rounded">+ Add Row</button>
            </div>

            <div id="items-container">
                @foreach($stockIn->items as $index => $item)
                <div class="grid grid-cols-5 gap-3 mb-3 item-row">
                    <input type="number" value="{{ $index+1 }}" class="border p-2 bg-gray-100 item-number" readonly>

                    <input type="text" name="items[{{ $index }}][item_description]" value="{{ $item->item_description }}" class="border p-2">

                    <input type="text" name="items[{{ $index }}][unit_of_measure]" value="{{ $item->unit_of_measure }}" class="border p-2">

                    <input type="number" name="items[{{ $index }}][quantity_ordered]" value="{{ $item->quantity_ordered }}" class="border p-2">

                    <button type="button" onclick="removeRow(this)" class="bg-red-500 text-white px-3">X</button>
                </div>
                @endforeach
            </div>
        </div>

        <button class="mt-6 bg-green-600 text-white px-6 py-2 rounded">
            Update
        </button>
    </form>
</div>

<script>
let index = {{ count($stockIn->items) }};

function addRow() {
    const container = document.getElementById('items-container');
    const number = document.querySelectorAll('.item-row').length + 1;

    container.insertAdjacentHTML('beforeend', `
    <div class="grid grid-cols-5 gap-3 mb-3 item-row">
        <input type="number" value="${number}" class="border p-2 bg-gray-100 item-number" readonly>
        <input type="text" name="items[${index}][item_description]" class="border p-2">
        <input type="text" name="items[${index}][unit_of_measure]" class="border p-2">
        <input type="number" name="items[${index}][quantity_ordered]" class="border p-2">
        <button type="button" onclick="removeRow(this)" class="bg-red-500 text-white px-3">X</button>
    </div>
    `);

    index++;
    renumber();
}

function removeRow(btn) {
    btn.closest('.item-row').remove();
    renumber();
}

function renumber() {
    document.querySelectorAll('.item-number').forEach((el, i) => {
        el.value = i + 1;
    });
}
</script>
@endsection