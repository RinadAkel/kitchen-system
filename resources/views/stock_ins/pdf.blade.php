<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Stock In PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #333; }
        th, td { padding: 6px; text-align: left; }
        h1 { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>Stock In</h1>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Source</th>
                <th>Received By</th>
                <th>Item Number</th>
                <th>Item Description</th>
                <th>Unit</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stockIns as $entry)
                @foreach($entry->items as $item)
                    <tr>
                        <td>{{ $entry->date }}</td>
                        <td>{{ $entry->source }}</td>
                        <td>{{ $entry->received_by }}</td>
                        <td>{{ $item->item_number }}</td>
                        <td>{{ $item->item_description }}</td>
                        <td>{{ $item->unit_of_measure }}</td>
                        <td>{{ $item->quantity_ordered }}</td>
                        <td>{{ $item->total }}</td>
                        <td>{{ $item->notes }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</body>
</html>