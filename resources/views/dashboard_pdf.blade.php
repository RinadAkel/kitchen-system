<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #333; }
        th, td { padding: 8px; text-align: left; }
        h1 { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>Dashboard Summary</h1>

    <table>
        <tr>
            <th>Metric</th>
            <th>Value</th>
        </tr>
        <tr>
            <td>Total Stock In</td>
            <td>{{ $totalStockIn }}</td>
        </tr>
        <tr>
            <td>Total Stock Out</td>
            <td>{{ $totalStockOut }}</td>
        </tr>
        <tr>
            <td>Remaining Stock</td>
            <td>{{ $remaining }}</td>
        </tr>
        <tr>
            <td>Center Entries</td>
            <td>{{ $centerCount }}</td>
        </tr>
        <tr>
            <td>Center Total Quantity</td>
            <td>{{ $centerTotalQuantity }}</td>
        </tr>
    </table>
</body>
</html>