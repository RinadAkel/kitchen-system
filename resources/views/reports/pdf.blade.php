<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Stock Report PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h1, h2 {
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table, th, td {
            border: 1px solid #333;
        }

        th, td {
            padding: 6px;
            text-align: left;
        }

        .section-title {
            margin-top: 20px;
            margin-bottom: 10px;
            font-size: 16px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Stock Report</h1>
    <p><strong>From:</strong> {{ $dateFrom }} &nbsp;&nbsp; <strong>To:</strong> {{ $dateTo }}</p>

    <div class="section-title">Stock In</div>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Source</th>
                <th>Received By</th>
                <th>Item</th>
                <th>Unit</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stockIns as $entry)
                @foreach($entry->items as $item)
                    <tr>
                        <td>{{ $entry->date }}</td>
                        <td>{{ $entry->source }}</td>
                        <td>{{ $entry->received_by }}</td>
                        <td>{{ $item->item_description }}</td>
                        <td>{{ $item->unit_of_measure }}</td>
                        <td>{{ $item->quantity_ordered }}</td>
                        <td>{{ $item->total }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <div class="section-title">Stock Out</div>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Received By</th>
                <th>Item</th>
                <th>Unit</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stockOuts as $entry)
                @foreach($entry->items as $item)
                    <tr>
                        <td>{{ $entry->date }}</td>
                        <td>{{ $entry->received_by }}</td>
                        <td>{{ $item->item_description }}</td>
                        <td>{{ $item->unit_of_measure }}</td>
                        <td>{{ $item->quantity_ordered }}</td>
                        <td>{{ $item->total }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <div class="section-title">Remaining Stock</div>
    <table>
        <thead>
            <tr>
                <th>Item Description</th>
                <th>Unit</th>
                <th>Total In</th>
                <th>Total Out</th>
                <th>Remaining</th>
            </tr>
        </thead>
        <tbody>
            @foreach($balances as $balance)
                <tr>
                    <td>{{ $balance['item_description'] }}</td>
                    <td>{{ $balance['unit_of_measure'] }}</td>
                    <td>{{ $balance['total_in'] }}</td>
                    <td>{{ $balance['total_out'] }}</td>
                    <td>{{ $balance['remaining'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">Center Distributions</div>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Center</th>
                <th>Item</th>
                <th>Quantity</th>
                <th>Size</th>
                <th>Organization</th>
            </tr>
        </thead>
        <tbody>
            @foreach($centerDistributions as $row)
                <tr>
                    <td>{{ $row->date }}</td>
                    <td>{{ $row->center }}</td>
                    <td>{{ $row->item }}</td>
                    <td>{{ $row->quantity }}</td>
                    <td>{{ $row->size }}</td>
                    <td>{{ $row->organization }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>