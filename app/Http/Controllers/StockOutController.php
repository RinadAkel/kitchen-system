<?php

namespace App\Http\Controllers;

use App\Models\BeneficiaryGroup;
use App\Models\Destination;
use App\Models\Item;
use App\Models\StockInItem;
use App\Models\StockOut;
use App\Models\StockOutItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Exports\StockOutExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class StockOutController extends Controller
{
    public function index(Request $request)
    {
        $query = StockOut::with('items')->latest();

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        if ($request->filled('received_bys')) {
            $query->whereIn('received_by', $request->received_bys);
        }

        if ($request->filled('item_descriptions')) {
            $itemDescriptions = $request->item_descriptions;

            $query->whereHas('items', function ($q) use ($itemDescriptions) {
                $q->whereIn('item_description', $itemDescriptions);
            });
        }

        if ($request->filled('units')) {
            $units = $request->units;

            $query->whereHas('items', function ($q) use ($units) {
                $q->whereIn('unit_of_measure', $units);
            });
        }

        $stockOuts = $query->get();

        $availableReceivedBys = StockOut::whereNotNull('received_by')
            ->where('received_by', '!=', '')
            ->distinct()
            ->orderBy('received_by')
            ->pluck('received_by');

        $availableItemDescriptions = StockOutItem::whereNotNull('item_description')
            ->where('item_description', '!=', '')
            ->distinct()
            ->orderBy('item_description')
            ->pluck('item_description');

        $availableUnits = StockOutItem::whereNotNull('unit_of_measure')
            ->where('unit_of_measure', '!=', '')
            ->distinct()
            ->orderBy('unit_of_measure')
            ->pluck('unit_of_measure');

        return view('stock_outs.index', compact(
            'stockOuts',
            'availableReceivedBys',
            'availableItemDescriptions',
            'availableUnits'
        ));
    }

    public function create()
    {
        $items = Item::orderBy('name')->get()->map(function ($item) {
            $totalIn = StockInItem::where('item_id', $item->id)->sum('total');
            $totalOut = StockOutItem::where('item_id', $item->id)->sum('total');

            $item->available_total = $totalIn - $totalOut;

            return $item;
        })->filter(function ($item) {
            return $item->available_total > 0;
        })->values();

        return view('stock_outs.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'received_by' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity_of_measure' => 'required|numeric|min:0.01',
            'items.*.quantity_ordered' => 'required|numeric|min:0.01',
            'items.*.notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $destination = Destination::firstOrCreate(
                ['name' => 'General'],
                ['organization' => null, 'location' => null, 'type' => null]
            );

            $group = BeneficiaryGroup::firstOrCreate(
                ['name' => 'General'],
                ['description' => null]
            );

            $stockOut = StockOut::create([
                'date' => $request->date,
                'received_by' => $request->received_by,
                'destination_id' => $destination->id,
                'beneficiary_group_id' => $group->id,
                'notes' => null,
                'user_id' => Auth::id(),
            ]);

            foreach ($request->items as $row) {
                $item = Item::findOrFail($row['item_id']);

                $quantityOrdered = (float) $row['quantity_ordered'];
                $total = $quantityOrdered;

                $totalIn = StockInItem::where('item_id', $item->id)->sum('total');
                $totalOut = StockOutItem::where('item_id', $item->id)->sum('total');
                $available = $totalIn - $totalOut;

                if ($total > $available) {
                    DB::rollBack();

                    return back()
                        ->withInput()
                        ->with('error', "The requested quantity for {$item->name} exceeds available stock. Available: {$available}");
                }

                $lastInItem = StockInItem::where('item_id', $item->id)->latest()->first();

                StockOutItem::create([
                    'stock_out_id' => $stockOut->id,
                    'item_id' => $item->id,
                    'item_number' => $lastInItem?->item_number,
                    'item_description' => $lastInItem?->item_description ?? $item->name,
                    'unit_of_measure' => $lastInItem?->unit_of_measure ?? $item->unit,
                    'quantity_of_measure' => null,
                    'quantity_ordered' => $quantityOrdered,
                    'total' => $total,
                    'notes' => $row['notes'] ?? null,
                    'quantity' => $total,
                ]);
            }

            DB::commit();

            return redirect()->route('stock-outs.index')
                ->with('success', 'Stock out entry saved successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Error saving data.');
        }
    }

    public function show(StockOut $stockOut)
    {
        $stockOut->load('items');

        return view('stock_outs.show', compact('stockOut'));
    }
    public function edit($id)
{
    $stockOut = \App\Models\StockOut::with('items')->findOrFail($id);
    $items = \App\Models\StockInItem::all();

    return view('stock_outs.edit', compact('stockOut','items'));
}

public function update(Request $request, $id)
{
    $stockOut = \App\Models\StockOut::findOrFail($id);

    $stockOut->update([
        'date' => $request->date,
        'received_by' => $request->received_by,
    ]);

    $stockOut->items()->delete();

    foreach ($request->items as $item) {
        $stockOut->items()->create($item);
    }

    return redirect()->route('stock-outs.index')->with('success', 'Updated successfully');
}

    public function destroy(StockOut $stockOut)
    {
        $stockOut->delete();

        return redirect()->route('stock-outs.index')
            ->with('success', 'Deleted successfully.');
    }
    public function exportExcel()
{
    return Excel::download(new StockOutExport, 'stock-out.xlsx');
}

public function exportPdf()
{
    $stockOuts = \App\Models\StockOut::with('items')->latest()->get();

    $pdf = Pdf::loadView('stock_outs.pdf', compact('stockOuts'));

    return $pdf->download('stock-out.pdf');
}
}