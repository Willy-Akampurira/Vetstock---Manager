<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use App\Models\Category;
use App\Models\StockAdjustment;
use App\Models\StockLot; // ✅ import StockLot model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    /**
     * Display a listing of all drugs with optional search.
     */
    public function index(Request $request)
    {
        $term = $request->query('q');

        // ✅ Drug-level data for summary cards or filters
        $drugs = Drug::with(['category', 'stockLots'])
            ->when($term, function ($query, $term) {
                $like = '%' . trim($term) . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('name', 'like', $like)
                    ->orWhere('sku', 'like', $like)
                    ->orWhereHas('category', fn($cat) => $cat->where('name', 'like', $like))
                    ->orWhereHas('stockLots', fn($lot) => $lot->where('batch_no', 'like', $like));
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        // ✅ Lot-level data for batch-wise Drug List table
        $lots = StockLot::with('drug.category')
            ->when($term, function ($query, $term) {
                $like = '%' . trim($term) . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('batch_no', 'like', $like)
                    ->orWhereHas('drug', fn($drug) =>
                        $drug->where('name', 'like', $like)
                            ->orWhere('sku', 'like', $like)
                            ->orWhereHas('category', fn($cat) => $cat->where('name', 'like', $like))
                    );
                });
            })
            ->orderByDesc('received_date')
            ->get();

        return view('inventory.index', compact('drugs', 'lots', 'term'));
    }

        /**
     * Show the form for creating a new drug.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        // ✅ Pass available units to the view for dropdown
        $units = ['pcs', 'kg', 'g', 'litre', 'ml', 'm', 'bgs'];
        return view('inventory.create', compact('categories', 'units'));
    }

    /**
     * Store a newly created drug in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'category_id'         => 'required|exists:categories,id',
            'batch_no'            => 'nullable|string|max:100',
            'quantity'            => 'required|numeric|min:0.01', // ✅ allow decimals for kg/ml
            'sku'                 => 'nullable|string|max:100',
            'stock'               => 'nullable|numeric|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'expiry_date'         => 'nullable|date',
            'cost_price'          => 'required|numeric|min:0',
            'sell_price'          => 'required|numeric|min:0',
            'received_date'       => 'nullable|date',
            'unit'                => 'required|in:pcs,kg,g,litre,ml,m,bgs', // ✅ new unit validation
        ]);

        if (!isset($validated['stock'])) {
            $validated['stock'] = $validated['quantity'];
        }

        if (!isset($validated['received_date'])) {
            $validated['received_date'] = now()->toDateString();
        }

        // ✅ Auto-fill setting_id with global expiry_threshold setting
        $validated['setting_id'] = \App\Models\Setting::where('key', 'expiry_threshold')->value('id');

        $drug = Drug::create($validated);

        // ✅ Create initial StockLot for this drug (batch-aware, with unit)
        StockLot::create([
            'drug_id'       => $drug->id,
            'batch_no'      => $validated['batch_no'],
            'expiry_date'   => $validated['expiry_date'],
            'quantity'      => $validated['quantity'],
            'cost_price'    => $validated['cost_price'],
            'sell_price'    => $validated['sell_price'],
            'received_date' => $validated['received_date'],
            'unit'          => $validated['unit'], // ✅ carry unit into stock lot
        ]);

        return redirect()->route('inventory.index')->with('success', 'Drug added successfully.');
    }

    /**
     * Display the specified drug.
     */
    public function show(Drug $drug)
    {
        return view('inventory.show', compact('drug'));
    }

    /**
     * Show the form for editing the specified drug.
     */
    public function edit(Drug $drug)
    {
        $categories = Category::orderBy('name')->get();
        return view('inventory.edit', compact('drug', 'categories'));
    }

    /**
     * Update the specified drug in storage.
     */
    public function update(Request $request, Drug $drug)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'category_id'         => 'required|exists:categories,id',
            'batch_no'            => 'nullable|string|max:100',
            'quantity'            => 'required|integer|min:0',
            'sku'                 => 'nullable|string|max:100',
            'stock'               => 'nullable|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'expiry_date'         => 'nullable|date',
            'cost_price'          => 'required|numeric|min:0',
            'sell_price'          => 'required|numeric|min:0',
            'received_date'       => 'nullable|date',
        ]);

        if (!isset($validated['stock'])) {
            $validated['stock'] = $validated['quantity'];
        }

        if (!isset($validated['received_date'])) {
            $validated['received_date'] = $drug->received_date ?? now()->toDateString();
        }

        $drug->update($validated);

        return redirect()->route('inventory.index')->with('success', 'Drug updated successfully.');
    }

    /**
     * Remove the specified drug from storage (soft delete).
     */
    public function destroy(Drug $drug)
    {
        $drug->delete();
        return redirect()->route('inventory.index')->with('success', 'Drug deleted successfully.');
    }

    /**
     * Restore a soft-deleted drug.
     */
    public function restore($id)
    {
        $drug = Drug::withTrashed()->findOrFail($id);
        $drug->restore();

        return redirect()->route('inventory.index')->with('success', 'Drug restored successfully.');
    }

    /**
     * Permanently delete a drug.
     */
    public function forceDelete($id)
    {
        $drug = Drug::withTrashed()->findOrFail($id);
        $drug->forceDelete();

        return redirect()->route('inventory.index')->with('success', 'Drug permanently deleted.');
    }

    /**
     * Show drugs that are low in stock.
     */
    public function lowStock()
    {
        $drugs = Drug::lowStock()->with('category')->get();
        return view('inventory.low-stock', compact('drugs'));
    }

    /**
     * Show expired drugs.
     */
    public function expired()
    {
        $drugs = Drug::expired()->with('category')->get();
        return view('inventory.expired', compact('drugs'));
    }

    /**
     * Adjust stock manually for a drug (audit-proof).
     */
    public function adjustStock(Request $request, StockLot $lot)
    {
        $data = $request->validate([
            'adjustment' => 'required|integer|not_in:0',
            'reason'     => 'required|in:damaged,expired,lost,correction,found,other',
            'note'       => 'nullable|string|max:255',
        ]);

        $previous = (int) $lot->quantity;
        $new      = $previous + $data['adjustment'];

        // ✅ Prevent negative stock
        if ($new < 0) {
            return back()->withErrors(['adjustment' => 'Adjustment would result in negative stock for this lot.']);
        }

        // ✅ Update the lot quantity
        $lot->update(['quantity' => $new]);

        // 📊 Recalculate drug total from all lots
        $totalStock = $lot->drug->stockLots()->sum('quantity');
        $lot->drug->update(['stock' => $totalStock]);

        // 📝 Log adjustment with lot reference
        StockAdjustment::create([
            'drug_id'        => $lot->drug_id,
            'stock_lot_id'   => $lot->id,
            'user_id'        => Auth::id(),
            'adjustment'     => $data['adjustment'],
            'reason'         => $data['reason'],
            'note'           => $data['note'],
            'previous_stock' => $previous,
            'new_stock'      => $new,
        ]);

        return redirect()
            ->route('inventory.stock-lots.index')
            ->with('success', 'Stock lot adjusted successfully.');
    }

    /**
     * Show the Restock form (similar to Add New Drug) for batch-aware restocking.
     */
    public function restockForm(Drug $drug)
    {
        $categories = Category::orderBy('name')->get();
        return view('inventory.restock', compact('drug', 'categories'));
    }

    /**
     * Handle Restock submission (create new StockLot and update drug total stock).
     */
    public function restockStore(Request $request, Drug $drug)
    {
        $validated = $request->validate([
            'batch_no'      => 'required|string|max:100',
            'quantity'      => 'required|integer|min:1',
            'expiry_date'   => 'required|date',
            'received_date' => 'required|date',
            'cost_price'    => 'required|numeric|min:0',
            'sell_price'    => 'required|numeric|min:0',
        ]);

        // ✅ Flip all previous 'new' lots for this drug to 'old'
        $drug->stockLots()
            ->where('stock_flag', 'new')
            ->update(['stock_flag' => 'old']);

        // ➕ Insert the new stock as a separate row with full details
        $drug->stockLots()->create([
            'batch_no'      => $validated['batch_no'],
            'expiry_date'   => $validated['expiry_date'],
            'quantity'      => $validated['quantity'],
            'cost_price'    => $validated['cost_price'],
            'sell_price'    => $validated['sell_price'],
            'received_date' => $validated['received_date'],
            'stock_flag'    => 'new',
        ]);

        // 📊 Recalculate total stock from all lots (old + new)
        $totalStock = $drug->stockLots()->sum('quantity');
        $drug->update(['stock' => $totalStock]);

        return redirect()
            ->route('inventory.stock-lots.index')
            ->with('success', 'Drug restocked successfully. Previous lots marked as old and new lot recorded.');
    }

    /**
     * Show the stock adjustment page.
     */
    public function adjustPage(Request $request)
{
    $term = $request->query('q');

    $lots = StockLot::with(['drug.category'])
        ->when($term, function ($query, $term) {
            $like = '%' . trim($term) . '%';
            $query->where(function ($q) use ($like) {
                $q->where('batch_no', 'like', $like)
                  ->orWhereHas('drug', function ($dq) use ($like) {
                      $dq->where('name', 'like', $like)
                         ->orWhere('sku', 'like', $like)
                         ->orWhereHas('category', function ($catQuery) use ($like) {
                             $catQuery->where('name', 'like', $like);
                         });
                  });
            });
        })
        ->orderByDesc('created_at')
        ->paginate(15)
        ->withQueryString();

    return view('inventory.adjust', compact('lots', 'term'));
}

    /**
     * Show trashed (soft-deleted) drugs.
     */
    public function trash()
    {
        $drugs = Drug::onlyTrashed()
            ->with('category')
            ->orderBy('deleted_at', 'desc')
            ->paginate(15);

        return view('inventory.trash', compact('drugs'));
    }
}
