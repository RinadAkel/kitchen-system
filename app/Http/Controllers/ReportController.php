<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Models\CenterDistribution;
use App\Models\StockIn;
use App\Models\StockInItem;
use App\Models\StockOut;
use App\Models\StockOutItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function daily(Request $request)
    {
        $dateFrom = $request->date_from ?? now()->startOfMonth()->toDateString();
        $dateTo = $request->date_to ?? now()->toDateString();

        $stockIns = StockIn::with('items')
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->latest()
            ->get();

        $stockOuts = StockOut::with('items')
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->latest()
            ->get();

        $centerDistributions = CenterDistribution::whereBetween('date', [$dateFrom, $dateTo])
            ->latest()
            ->get();

        $balances = StockInItem::select(
                'item_description',
                'unit_of_measure',
                DB::raw('SUM(total) as total_in')
            )
            ->whereHas('stockIn', function ($query) use ($dateTo) {
                $query->whereDate('date', '<=', $dateTo);
            })
            ->groupBy('item_description', 'unit_of_measure')
            ->get()
            ->map(function ($inRow) use ($dateTo) {
                $totalOut = StockOutItem::where('item_description', $inRow->item_description)
                    ->whereHas('stockOut', function ($query) use ($dateTo) {
                        $query->whereDate('date', '<=', $dateTo);
                    })
                    ->sum('total');

                return [
                    'item_description' => $inRow->item_description,
                    'unit_of_measure' => $inRow->unit_of_measure,
                    'total_in' => $inRow->total_in,
                    'total_out' => $totalOut,
                    'remaining' => $inRow->total_in - $totalOut,
                ];
            });

        return view('reports.daily', compact(
            'dateFrom',
            'dateTo',
            'stockIns',
            'stockOuts',
            'balances',
            'centerDistributions'
        ));
    }

    public function exportPdf(Request $request)
    {
        $dateFrom = $request->date_from ?? now()->startOfMonth()->toDateString();
        $dateTo = $request->date_to ?? now()->toDateString();

        $stockIns = StockIn::with('items')
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->latest()
            ->get();

        $stockOuts = StockOut::with('items')
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->latest()
            ->get();

        $centerDistributions = CenterDistribution::whereBetween('date', [$dateFrom, $dateTo])
            ->latest()
            ->get();

        $balances = StockInItem::select(
                'item_description',
                'unit_of_measure',
                DB::raw('SUM(total) as total_in')
            )
            ->whereHas('stockIn', function ($query) use ($dateTo) {
                $query->whereDate('date', '<=', $dateTo);
            })
            ->groupBy('item_description', 'unit_of_measure')
            ->get()
            ->map(function ($inRow) use ($dateTo) {
                $totalOut = StockOutItem::where('item_description', $inRow->item_description)
                    ->whereHas('stockOut', function ($query) use ($dateTo) {
                        $query->whereDate('date', '<=', $dateTo);
                    })
                    ->sum('total');

                return [
                    'item_description' => $inRow->item_description,
                    'unit_of_measure' => $inRow->unit_of_measure,
                    'total_in' => $inRow->total_in,
                    'total_out' => $totalOut,
                    'remaining' => $inRow->total_in - $totalOut,
                ];
            });

        $pdf = Pdf::loadView('reports.pdf', compact(
            'dateFrom',
            'dateTo',
            'stockIns',
            'stockOuts',
            'balances',
            'centerDistributions'
        ));

        return $pdf->download('report.pdf');
    }

    public function exportExcel(Request $request)
    {
        $dateFrom = $request->date_from ?? now()->startOfMonth()->toDateString();
        $dateTo = $request->date_to ?? now()->toDateString();

        return Excel::download(new ReportExport($dateFrom, $dateTo), 'report.xlsx');
    }
}