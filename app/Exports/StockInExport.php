<?php

namespace App\Exports;

use App\Models\StockIn;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class StockInExport implements FromCollection
{
    public function collection()
    {
        $rows = collect();

        $rows->push([
            'Date',
            'Source',
            'Received By',
            'Item Number',
            'Item Description',
            'Unit of Measure',
            'Quantity',
            'Total',
            'Notes',
        ]);

        $entries = StockIn::with('items')->latest()->get();

        foreach ($entries as $entry) {
            foreach ($entry->items as $item) {
                $rows->push([
                    $entry->date,
                    $entry->source,
                    $entry->received_by,
                    $item->item_number,
                    $item->item_description,
                    $item->unit_of_measure,
                    $item->quantity_ordered,
                    $item->total,
                    $item->notes,
                ]);
            }
        }

        return new Collection($rows);
    }
}