<?php

namespace App\Exports;

use App\Models\CenterDistribution;
use App\Models\StockIn;
use App\Models\StockInItem;
use App\Models\StockOut;
use App\Models\StockOutItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;

class StockReportExport implements FromCollection
{
    protected string $dateFrom;
    protected string $dateTo;

    public function __construct(string $dateFrom, string $dateTo)
    {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
    }

    public function collection()
    {
        $rows = collect();

        $rows->push([
            'Section' => 'REPORT PERIOD',
            'Date' => $this->dateFrom . ' to ' . $this->dateTo,
            'Source/Received By' => '',
            'Item' => '',
            'Unit' => '',
            'Quantity' => '',
            'Total' => '',
            'Notes/Extra' => '',
        ]);

        $rows->push([
            'Section' => '',
            'Date' => '',
            'Source/Received By' => '',
            'Item' => '',
            'Unit' => '',
            'Quantity' => '',
            'Total' => '',
            'Notes/Extra' => '',
        ]);

        $rows->push([
            'Section' => 'STOCK IN',
            'Date' => 'Date',
            'Source/Received By' => 'Source / Received By',
            'Item' => 'Item Description',
            'Unit' => 'Unit',
            'Quantity' => 'Quantity',
            'Total' => 'Total',
            'Notes/Extra' => 'Notes',
        ]);

        $stockIns = StockIn::with('items')
            ->whereBetween('date', [$this->dateFrom, $this->dateTo])
            ->latest()
            ->get();

        foreach ($stockIns as $entry) {
            foreach ($entry->items as $item) {
                $rows->push([
                    'Section' => 'Stock In',
                    'Date' => $entry->date,
                    'Source/Received By' => trim(($entry->source ?? '-') . ' / ' . ($entry->received_by ?? '-')),
                    'Item' => $item->item_description,
                    'Unit' => $item->unit_of_measure,
                    'Quantity' => $item->quantity_ordered,
                    'Total' => $item->total,
                    'Notes/Extra' => $item->notes,
                ]);
            }
        }

        $rows->push([
            'Section' => '',
            'Date' => '',
            'Source/Received By' => '',
            'Item' => '',
            'Unit' => '',
            'Quantity' => '',
            'Total' => '',
            'Notes/Extra' => '',
        ]);

        $rows->push([
            'Section' => 'STOCK OUT',
            'Date' => 'Date',
            'Source/Received By' => 'Received By',
            'Item' => 'Item Description',
            'Unit' => 'Unit',
            'Quantity' => 'Quantity',
            'Total' => 'Total',
            'Notes/Extra' => 'Notes',
        ]);

        $stockOuts = StockOut::with('items')
            ->whereBetween('date', [$this->dateFrom, $this->dateTo])
            ->latest()
            ->get();

        foreach ($stockOuts as $entry) {
            foreach ($entry->items as $item) {
                $rows->push([
                    'Section' => 'Stock Out',
                    'Date' => $entry->date,
                    'Source/Received By' => $entry->received_by,
                    'Item' => $item->item_description,
                    'Unit' => $item->unit_of_measure,
                    'Quantity' => $item->quantity_ordered,
                    'Total' => $item->total,
                    'Notes/Extra' => $item->notes,
                ]);
            }
        }

        $rows->push([
            'Section' => '',
            'Date' => '',
            'Source/Received By' => '',
            'Item' => '',
            'Unit' => '',
            'Quantity' => '',
            'Total' => '',
            'Notes/Extra' => '',
        ]);

        $rows->push([
            'Section' => 'REMAINING STOCK',
            'Date' => '',
            'Source/Received By' => '',
            'Item' => 'Item Description',
            'Unit' => 'Unit',
            'Quantity' => 'Total In',
            'Total' => 'Total Out',
            'Notes/Extra' => 'Remaining',
        ]);

        $balances = StockInItem::select(
                'item_description',
                'unit_of_measure',
                DB::raw('SUM(total) as total_in')
            )
            ->groupBy('item_description', 'unit_of_measure')
            ->get()
            ->map(function ($inRow) {
                $totalOut = StockOutItem::where('item_description', $inRow->item_description)->sum('total');

                return [
                    'item_description' => $inRow->item_description,
                    'unit_of_measure' => $inRow->unit_of_measure,
                    'total_in' => $inRow->total_in,
                    'total_out' => $totalOut,
                    'remaining' => $inRow->total_in - $totalOut,
                ];
            });

        foreach ($balances as $balance) {
            $rows->push([
                'Section' => 'Remaining',
                'Date' => '',
                'Source/Received By' => '',
                'Item' => $balance['item_description'],
                'Unit' => $balance['unit_of_measure'],
                'Quantity' => $balance['total_in'],
                'Total' => $balance['total_out'],
                'Notes/Extra' => $balance['remaining'],
            ]);
        }

        $rows->push([
            'Section' => '',
            'Date' => '',
            'Source/Received By' => '',
            'Item' => '',
            'Unit' => '',
            'Quantity' => '',
            'Total' => '',
            'Notes/Extra' => '',
        ]);

        $rows->push([
            'Section' => 'CENTER DISTRIBUTIONS',
            'Date' => 'Date',
            'Source/Received By' => 'Center',
            'Item' => 'Item',
            'Unit' => 'Size',
            'Quantity' => 'Quantity',
            'Total' => '',
            'Notes/Extra' => 'Organization',
        ]);

        $centerDistributions = CenterDistribution::whereBetween('date', [$this->dateFrom, $this->dateTo])
            ->latest()
            ->get();

        foreach ($centerDistributions as $row) {
            $rows->push([
                'Section' => 'Center Distribution',
                'Date' => $row->date,
                'Source/Received By' => $row->center,
                'Item' => $row->item,
                'Unit' => $row->size,
                'Quantity' => $row->quantity,
                'Total' => '',
                'Notes/Extra' => $row->organization,
            ]);
        }

        return new Collection($rows);
    }
}