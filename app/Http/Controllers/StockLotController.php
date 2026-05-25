<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use App\Models\StockLot;
use Illuminate\Http\Request;

class StockLotController extends Controller
{
    /**
     * Display stock lots with optional filter: new, old, or all.
     */
    public function index(Request $request)
    {
        $filter = $request->query('filter');

        $query = StockLot::with('drug')->orderByDesc('received_date');

        if ($filter === 'new') {
            $lots = $query->where('stock_flag', 'new')->get();
        } elseif ($filter === 'old') {
            $lots = $query->where('stock_flag', 'old')->get();
        } else {
            $lots = $query->get();
        }

        return view('inventory.stock-lots.index', compact('lots', 'filter'));
    }

    /**
     * Display trashed lots only.
     */
    public function trash()
    {
        $lots = StockLot::onlyTrashed()
            ->with('drug')
            ->orderByDesc('deleted_at')
            ->get();

        return view('inventory.stock-lots.trash', compact('lots'));
    }

    /**
     * Show details of a single lot.
     */
    public function show(StockLot $lot)
    {
        return view('inventory.stock-lots.show', compact('lot'));
    }

    /**
     * Edit an existing lot (if corrections are needed).
     */
    public function edit(StockLot $lot)
    {
        // ✅ Pass units for dropdown
        $units = ['pcs','kg','g','litre','ml','m','bgs'];
        return view('inventory.stock-lots.edit', compact('lot', 'units'));
    }

    /**
     * Update an existing lot.
     */
    public function update(Request $request, StockLot $lot)
    {
        $validated = $request->validate([
            'batch_no'      => 'nullable|string|max:255',
            'expiry_date'   => 'nullable|date',
            'quantity'      => 'required|numeric|min:0.01', // ✅ allow decimals
            'unit'          => 'required|in:pcs,kg,g,litre,ml,m,bgs', // ✅ validate unit
            'cost_price'    => 'required|numeric|min:0',
            'sell_price'    => 'required|numeric|min:0',
            'received_date' => 'required|date',
            'stock_flag'    => 'nullable|in:new,old',
        ]);

        $lot->update($validated);

        // ✅ Recalculate drug total from active lots
        $drug = $lot->drug;
        $total = $drug->stockLots()->whereNull('deleted_at')->sum('quantity');
        $drug->update(['stock' => $total]);

        return redirect()
            ->route('inventory.stock-lots.index')
            ->with('success', 'Stock lot updated successfully.');
    }

    /**
     * Soft delete a lot.
     */
    public function destroy(StockLot $lot)
    {
        $lot->delete();

        // Recalculate drug total from active lots
        $drug = $lot->drug;
        $total = $drug->stockLots()->whereNull('deleted_at')->sum('quantity');
        $drug->update(['stock' => $total]);

        return redirect()
            ->route('inventory.stock-lots.index')
            ->with('success', 'Stock lot moved to Trash.');
    }

    /**
     * Restore a soft-deleted lot.
     */
    public function restore($id)
    {
        $lot = StockLot::onlyTrashed()->findOrFail($id);
        $lot->restore();

        // Recalculate drug total
        $drug = $lot->drug;
        $total = $drug->stockLots()->whereNull('deleted_at')->sum('quantity');
        $drug->update(['stock' => $total]);

        return redirect()
            ->route('inventory.stock-lots.trash')
            ->with('success', 'Stock lot restored successfully.');
    }

    /**
     * Permanently delete a trashed lot.
     */
    public function forceDelete($id)
    {
        $lot = StockLot::onlyTrashed()->findOrFail($id);
        $drug = $lot->drug;

        $lot->forceDelete();

        // Recalculate drug total
        $total = $drug->stockLots()->whereNull('deleted_at')->sum('quantity');
        $drug->update(['stock' => $total]);

        return redirect()
            ->route('inventory.stock-lots.trash')
            ->with('success', 'Stock lot permanently deleted.');
    }
}
