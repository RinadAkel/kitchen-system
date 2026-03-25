<?php

namespace App\Http\Controllers;

use App\Exports\StockInExport;
use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockInItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class StockInController extends Controller
{
    public function index(Request $request)
    {
        $query = StockIn::with('items')->latest();

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        if ($request->filled('sources')) {
            $query->whereIn('source', $request->sources);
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

        $stockIns = $query->get();

        $availableSources = StockIn::whereNotNull('source')
            ->where('source', '!=', '')
            ->distinct()
            ->orderBy('source')
            ->pluck('source');

        $availableReceivedBys = StockIn::whereNotNull('received_by')
            ->where('received_by', '!=', '')
            ->distinct()
            ->orderBy('received_by')
            ->pluck('received_by');

        $availableItemDescriptions = StockInItem::whereNotNull('item_description')
            ->where('item_description', '!=', '')
            ->distinct()
            ->orderBy('item_description')
            ->pluck('item_description');

        return view('stock_ins.index', compact(
            'stockIns',
            'availableSources',
            'availableReceivedBys',
            'availableItemDescriptions'
        ));
    }

    public function create()
    {
        return view('stock_ins.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'source' => 'nullable|string|max:255',
            'received_by' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.item_description' => 'required|string|max:255',
            'items.*.unit_of_measure' => 'nullable|string|max:255',
            'items.*.quantity_ordered' => 'required|numeric|min:0.01',
            'items.*.item_number' => 'nullable|integer',
            'items.*.notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $stockIn = StockIn::create([
                'date' => $request->date,
                'source' => $request->source,
                'received_by' => $request->received_by,
                'notes' => null,
                'user_id' => Auth::id(),
            ]);

            foreach ($request->items as $row) {
                $item = Item::firstOrCreate(
                    ['name' => $row['item_description']],
                    [
                        'category' => null,
                        'unit' => $row['unit_of_measure'] ?? 'unit',
                    ]
                );

                $quantityOrdered = (float) $row['quantity_ordered'];
                $total = $quantityOrdered;

                StockInItem::create([
                    'stock_in_id' => $stockIn->id,
                    'item_id' => $item->id,
                    'item_number' => $row['item_number'] ?? null,
                    'item_description' => $row['item_description'],
                    'unit_of_measure' => $row['unit_of_measure'] ?? null,
                    'quantity_of_measure' => null,
                    'quantity_ordered' => $quantityOrdered,
                    'total' => $total,
                    'notes' => $row['notes'] ?? null,
                    'quantity' => $total,
                ]);
            }

            DB::commit();

            return redirect()->route('stock-ins.index')
                ->with('success', 'Stock in entry added successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Something went wrong while saving the stock in entry.');
        }
    }

    public function show(StockIn $stockIn)
    {
        $stockIn->load('items');

        return view('stock_ins.show', compact('stockIn'));
    }

    public function edit($id)
    {
        $stockIn = StockIn::with('items')->findOrFail($id);

        return view('stock_ins.edit', compact('stockIn'));
    }

    public function update(Request $request, $id)
    {
        $stockIn = StockIn::findOrFail($id);

        $stockIn->update([
            'date' => $request->date,
            'source' => $request->source,
            'received_by' => $request->received_by,
        ]);

        $stockIn->items()->delete();

        foreach ($request->items as $item) {
            $quantityOrdered = (float) ($item['quantity_ordered'] ?? 0);

            $stockIn->items()->create([
                'item_number' => $item['item_number'] ?? null,
                'item_description' => $item['item_description'] ?? null,
                'unit_of_measure' => $item['unit_of_measure'] ?? null,
                'quantity_of_measure' => null,
                'quantity_ordered' => $quantityOrdered,
                'total' => $quantityOrdered,
                'notes' => $item['notes'] ?? null,
                'quantity' => $quantityOrdered,
            ]);
        }

        return redirect()->route('stock-ins.index')->with('success', 'Stock In updated successfully');
    }

    public function destroy(StockIn $stockIn)
    {
        $stockIn->delete();

        return redirect()->route('stock-ins.index')
            ->with('success', 'Stock in entry deleted successfully.');
    }

    public function exportExcel()
    {
        return Excel::download(new StockInExport, 'stock-in.xlsx');
    }

    public function exportPdf()
    {
        $stockIns = StockIn::with('items')->latest()->get();

        $pdf = Pdf::loadView('stock_ins.pdf', compact('stockIns'));

        return $pdf->download('stock-in.pdf');
    }
}