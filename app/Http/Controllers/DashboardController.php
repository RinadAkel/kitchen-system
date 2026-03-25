<?php

namespace App\Http\Controllers;

use App\Models\CenterDistribution;
use App\Models\StockInItem;
use App\Models\StockOutItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\DashboardExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $dateFrom = $request->date_from ?? now()->startOfMonth()->toDateString();
        $dateTo = $request->date_to ?? now()->toDateString();

        $totalStockIn = StockInItem::whereHas('stockIn', function ($query) use ($dateFrom, $dateTo) {
            $query->whereBetween('date', [$dateFrom, $dateTo]);
        })->sum('total');

        $totalStockOut = StockOutItem::whereHas('stockOut', function ($query) use ($dateFrom, $dateTo) {
            $query->whereBetween('date', [$dateFrom, $dateTo]);
        })->sum('total');

        $remaining = $totalStockIn - $totalStockOut;

        $centerCount = CenterDistribution::whereBetween('date', [$dateFrom, $dateTo])->count();
        $centerTotalQuantity = CenterDistribution::whereBetween('date', [$dateFrom, $dateTo])->sum('quantity');

        $stockInByItem = StockInItem::select('item_description', DB::raw('SUM(total) as total'))
            ->whereHas('stockIn', function ($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('date', [$dateFrom, $dateTo]);
            })
            ->groupBy('item_description')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $centerDistributionByCenter = CenterDistribution::select('center', DB::raw('SUM(quantity) as total'))
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->groupBy('center')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $pieLabels = ['Stock In', 'Stock Out'];
        $pieData = [$totalStockIn, $totalStockOut];

        $barLabels = $stockInByItem->pluck('item_description')->toArray();
        $barData = $stockInByItem->pluck('total')->toArray();

        $centerLabels = $centerDistributionByCenter->pluck('center')->toArray();
        $centerData = $centerDistributionByCenter->pluck('total')->toArray();

        return view('dashboard', compact(
            'dateFrom',
            'dateTo',
            'totalStockIn',
            'totalStockOut',
            'remaining',
            'centerCount',
            'centerTotalQuantity',
            'pieLabels',
            'pieData',
            'barLabels',
            'barData',
            'centerLabels',
            'centerData'
        ));
    }
    public function exportExcel()
{
    return Excel::download(new DashboardExport, 'dashboard.xlsx');
}

public function exportPdf()
{
    $totalStockIn = \App\Models\StockInItem::sum('total');
    $totalStockOut = \App\Models\StockOutItem::sum('total');
    $remaining = $totalStockIn - $totalStockOut;
    $centerCount = \App\Models\CenterDistribution::count();
    $centerTotalQuantity = \App\Models\CenterDistribution::sum('quantity');

    $pdf = Pdf::loadView('dashboard_pdf', compact(
        'totalStockIn',
        'totalStockOut',
        'remaining',
        'centerCount',
        'centerTotalQuantity'
    ));

    return $pdf->download('dashboard.pdf');
}
}