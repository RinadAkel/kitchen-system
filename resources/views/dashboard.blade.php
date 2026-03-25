@extends('layouts.app')

@section('content')
<div class="py-8 max-w-7xl mx-auto px-4">
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>
    <div class="flex gap-2">
    <a href="{{ route('stock-ins.excel') }}" class="bg-green-600 text-white px-4 py-2 rounded">Export Excel</a>
    <a href="{{ route('stock-ins.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded">Export PDF</a>
</div>

    <form method="GET" action="{{ route('dashboard') }}" class="bg-white rounded shadow p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm mb-1">Date From</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block text-sm mb-1">Date To</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="w-full border rounded p-2">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">
                    Filter
                </button>
                <a href="{{ route('dashboard') }}" class="bg-gray-200 px-4 py-2 rounded">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded shadow">
            <p class="text-gray-500">Total Stock In</p>
            <p class="text-2xl font-bold text-green-600">{{ $totalStockIn }}</p>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <p class="text-gray-500">Total Stock Out</p>
            <p class="text-2xl font-bold text-red-600">{{ $totalStockOut }}</p>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <p class="text-gray-500">Remaining Stock</p>
            <p class="text-2xl font-bold text-indigo-600">{{ $remaining }}</p>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <p class="text-gray-500">Center Entries</p>
            <p class="text-2xl font-bold">{{ $centerCount }}</p>
            <p class="text-sm text-gray-400 mt-1">Total Quantity: {{ $centerTotalQuantity }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-lg font-bold mb-4">Stock In vs Stock Out</h2>
            <canvas id="stockPieChart"></canvas>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-lg font-bold mb-4">Top Stock In Items</h2>
            <canvas id="stockBarChart"></canvas>
        </div>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-lg font-bold mb-4">Center Distribution by Center</h2>
        <canvas id="centerBarChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const stockPieCtx = document.getElementById('stockPieChart');
    new Chart(stockPieCtx, {
        type: 'pie',
        data: {
            labels: @json($pieLabels),
            datasets: [{
                data: @json($pieData)
            }]
        }
    });

    const stockBarCtx = document.getElementById('stockBarChart');
    new Chart(stockBarCtx, {
        type: 'bar',
        data: {
            labels: @json($barLabels),
            datasets: [{
                label: 'Total Stock In',
                data: @json($barData)
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });

    const centerBarCtx = document.getElementById('centerBarChart');
    new Chart(centerBarCtx, {
        type: 'bar',
        data: {
            labels: @json($centerLabels),
            datasets: [{
                label: 'Center Distribution Quantity',
                data: @json($centerData)
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });
</script>
@endsection