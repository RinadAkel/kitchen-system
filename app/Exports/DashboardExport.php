<?php

namespace App\Exports;

use App\Models\CenterDistribution;
use App\Models\StockInItem;
use App\Models\StockOutItem;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class DashboardExport implements FromCollection
{
    public function collection()
    {
        $totalStockIn = StockInItem::sum('total');
        $totalStockOut = StockOutItem::sum('total');
        $remaining = $totalStockIn - $totalStockOut;
        $centerCount = CenterDistribution::count();
        $centerTotalQuantity = CenterDistribution::sum('quantity');

        return new Collection([
            ['Metric', 'Value'],
            ['Total Stock In', $totalStockIn],
            ['Total Stock Out', $totalStockOut],
            ['Remaining Stock', $remaining],
            ['Center Entries', $centerCount],
            ['Center Total Quantity', $centerTotalQuantity],
        ]);
    }
}