<?php

namespace App\Exports;

use App\Models\CenterDistribution;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class ReportExport implements FromCollection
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

        $rows->push(['REPORT PERIOD', $this->dateFrom . ' to ' . $this->dateTo]);
        $rows->push([]);

        $rows->push(['STOCK IN']);
        $rows->push(['Date', 'Source', 'Received By', 'Item', 'Unit', 'Quantity', 'Total', 'Notes']);

        $stockIns = StockIn::with('items')
            ->whereBetween('date', [$this->dateFrom, $this->dateTo])
            ->get();

        foreach ($stockIns as $entry) {
            foreach ($entry->items as $item) {
                $rows->push([
                    $entry->date,
                    $entry->source,
                    $entry->received_by,
                    $item->item_description,
                    $item->unit_of_measure,
                    $item->quantity_ordered,
                    $item->total,
                    $item->notes,
                ]);
            }
        }

        $rows->push([]);
        $rows->push(['STOCK OUT']);
        $rows->push(['Date', 'Received By', 'Item', 'Unit', 'Quantity', 'Total', 'Notes']);

        $stockOuts = StockOut::with('items')
            ->whereBetween('date', [$this->dateFrom, $this->dateTo])
            ->get();

        foreach ($stockOuts as $entry) {
            foreach ($entry->items as $item) {
                $rows->push([
                    $entry->date,
                    $entry->received_by,
                    $item->item_description,
                    $item->unit_of_measure,
                    $item->quantity_ordered,
                    $item->total,
                    $item->notes,
                ]);
            }
        }

        $rows->push([]);
        $rows->push(['CENTER DISTRIBUTIONS']);
        $rows->push(['Date', 'Center', 'Item', 'Quantity', 'Size', 'Organization']);

        $centers = CenterDistribution::whereBetween('date', [$this->dateFrom, $this->dateTo])->get();

        foreach ($centers as $row) {
            $rows->push([
                $row->date,
                $row->center,
                $row->item,
                $row->quantity,
                $row->size,
                $row->organization,
            ]);
        }

        return new Collection($rows);
    }
}