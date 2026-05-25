<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\StockLot;
use App\Models\Customer;
use App\Models\Credit;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class SalesController extends Controller
{
    /**
     * Display a listing of all sales with optional date filters.
     */
    public function index(Request $request)
    {
        $query = Sale::with(['stockLot.drug', 'user'])
            ->when($request->filled('from'), fn($q) => $q->whereDate('sale_date', '>=', $request->input('from')))
            ->when($request->filled('to'), fn($q) => $q->whereDate('sale_date', '<=', $request->input('to')));
    
        // Paginated sales list
        $sales = (clone $query)->orderByDesc('sale_date')->paginate(20);
    
        // ✅ Calculate totals
        $totalAmount    = (clone $query)->sum('total_amount');
        $totalCost      = (clone $query)->sum('total_cost');
        $totalProfit    = (clone $query)->get()->sum(fn($s) => $s->total_amount - $s->total_cost);
        $unitsSold      = (clone $query)->sum('quantity');
    
        // ✅ Cash sales (exclude credit)
        $cashSalesQuery = (clone $query)->whereDoesntHave('credit');
        $totalCashSales = $cashSalesQuery->sum('total_amount');
    
        // ✅ Build summary array with guaranteed keys
        $summary = [
            'total_amount'     => $totalAmount,
            'total_cost'       => $totalCost,
            'total_profit'     => $totalProfit,
            'units_sold'       => $unitsSold,
            'total_cash_sales' => $totalCashSales, // ✅ guaranteed key
        ];
    
        return view('sales.history', compact('sales', 'summary'));
    }

    /**
     * Show the form for creating a new sale.
     */
    public function create(Request $request)
    {
        // Capture search query from GET request
        $query = trim($request->input('lotSearch'));

        // Start building query for active lots (quantity > 0 and not expired)
        $lotsQuery = StockLot::with('drug')
            ->where('quantity', '>', 0)
            ->where(function ($q) {
                $q->whereNull('expiry_date')
                  ->orWhere('expiry_date', '>', Carbon::today());
            });

        // Apply search filter if query is provided
        if (!empty($query)) {
            $lotsQuery->where(function ($q) use ($query) {
                // Search by related drug name (via drug_id → drugs.name)
                $q->whereHas('drug', function ($drugQuery) use ($query) {
                    $drugQuery->where('name', 'like', '%' . $query . '%');
                })
                // Or search directly by batch number in stock_lots
                ->orWhere('batch_no', 'like', '%' . $query . '%');
            });
        }

        // Execute query
        $lots = $lotsQuery->orderBy('received_date', 'desc')->get();

        // Prepare "no results" message if search query provided but no matches found
        $noResults = (!empty($query) && $lots->isEmpty())
            ? 'No active lots found for "' . e($query) . '"'
            : null;

        // Return view with all variables
        return view('sales.create', [
            'lots'      => $lots,
            'query'     => $query,
            'noResults' => $noResults,
        ]);
    }

    /**
     * Store a newly created sale in storage.
     */
    public function store(Request $request)
    {
        // If POS scanner provided batch_no text, sanitize and resolve it to stock_lot_id
        if ($request->filled('batch_no')) {
            $rawBatch = $request->batch_no;
    
            // Regex to extract batch number patterns (BN12345, BATCH123, LOT5678 etc.)
            if (preg_match('/(BN\d+|BATCH\s*\d+|LOT\s*\d+)/i', $rawBatch, $matches)) {
                $cleanBatchNo = preg_replace('/\s+/', '', $matches[0]);
            } else {
                $cleanBatchNo = trim($rawBatch);
            }
    
            $lot = StockLot::where('batch_no', $cleanBatchNo)->first();
            if (!$lot) {
                return back()->withErrors(['batch_no' => 'Batch number not found in stock lots.']);
            }
            $request->merge(['stock_lot_id' => $lot->id]);
        }
    
        $validated = $request->validate([
            'stock_lot_id'   => 'required|exists:stock_lots,id',
            'unit'           => 'required|string|in:pcs,kg,g,litre,ml,m,bgs',
            'quantity'       => 'required|numeric|min:0.01',
            'sale_date'      => 'nullable|date',
            'discount'       => 'nullable|numeric|min:0',
            'tax'            => 'nullable|numeric|min:0',
            'cost_price'     => 'nullable|numeric|min:0',
            'selling_price'  => 'nullable|numeric|min:0',
            'payment_type'   => 'required|in:cash,credit',
            'customer_name'  => $request->payment_type === 'credit' ? 'required|string|max:255' : 'nullable',
        ]);
    
        $lot  = StockLot::with('drug')->findOrFail($validated['stock_lot_id']);
        $drug = $lot->drug;
    
        // Prevent selling expired lots (allow accessories with no expiry_date)
        if ($lot->expiry_date && $lot->expiry_date->isPast()) {
            return back()->withErrors(['stock_lot_id' => 'This lot is expired and cannot be sold.']);
        }
    
        // Prevent overselling
        if ($lot->quantity < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Not enough stock available in this lot.']);
        }
    
        $quantity     = $validated['quantity'];
        // Hybrid logic: use override if provided, else fallback to lot values
        $costPrice    = $request->filled('cost_price') ? $request->cost_price : $lot->cost_price;
        $sellingPrice = $request->filled('selling_price') ? $request->selling_price : $lot->sell_price;
    
        $discount     = $validated['discount'] ?? 0;
        $tax          = $validated['tax'] ?? 0;
    
        $totalCost    = $costPrice * $quantity;
        $totalAmount  = ($sellingPrice * $quantity) - $discount + $tax;
    
        // Create sale record
        $sale = Sale::create([
            'stock_lot_id'  => $lot->id,
            'drug_id'       => $drug->id,
            'batch_no'      => $lot->batch_no,
            'unit'          => $validated['unit'],
            'quantity'      => $quantity,
            'cost_price'    => $costPrice,
            'selling_price' => $sellingPrice,
            'discount'      => $discount,
            'tax'           => $tax,
            'total_cost'    => $totalCost,
            'total_amount'  => $totalAmount,
            'sale_date'     => $validated['sale_date'] ?? Carbon::today(),
            'entered_by'    => Auth::id(),
        ]);
    
        // Deduct from lot
        $lot->decrement('quantity', $quantity);
    
        // Update drug total from active lots only
        $drug->update(['stock' => $drug->stockLots()->whereNull('deleted_at')->sum('quantity')]);
    
        // ✅ Handle Credit Sale
        if ($validated['payment_type'] === 'credit') {
            $customer = Customer::firstOrCreate(['name' => $validated['customer_name']]);
    
            Credit::create([
                'sale_id'     => $sale->id,
                'customer_id' => $customer->id,
                'amount_due'  => $sale->total_amount,
                'amount_paid' => 0,
                'balance'     => $sale->total_amount,
                'status'      => 'open',
            ]);
        }
    
        return redirect()->route('sales.show', $sale->id)
                        ->with('success', 'Sale recorded successfully.');
    }

        /**
     * Display the specified sale (reuses history view for consistency).
     */
    public function show(Sale $sale)
    {
        // Load relationships and wrap in a collection
        $sales = collect([$sale->load(['stockLot.drug', 'user', 'credit'])]);
    
        // ✅ Calculate totals
        $totalAmount     = $sales->sum('total_amount');
        $totalCost       = $sales->sum('total_cost');
        $totalProfit     = $sales->sum(fn($s) => $s->total_amount - $s->total_cost);
        $unitsSold       = $sales->sum('quantity');
        // ✅ Cash sales: exclude if sale has a credit relation
        $totalCashSales  = $sales->filter(fn($s) => !$s->credit)->sum('total_amount');
    
        $summary = [
            'total_amount'     => $totalAmount,
            'total_cost'       => $totalCost,
            'total_profit'     => $totalProfit,
            'units_sold'       => $unitsSold,
            'total_cash_sales' => $totalCashSales, // ✅ guaranteed key
        ];
    
        // Paginate the single sale for consistency with history view
        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $sales,
            $sales->count(),
            $sales->count(),
            1,
            ['path' => url()->current()]
        );
    
        return view('sales.history', ['sales' => $paginated, 'summary' => $summary]);
    }

    /**
     * Edit a sale.
     */
    public function edit(Sale $sale)
    {
        $sale->load('stockLot.drug');
        return view('sales.edit', compact('sale'));
    }

    /**
     * Update a sale.
     */
    public function update(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'sale_date' => 'required|date',
            'unit'      => 'required|string|in:pcs,kg,g,litre,ml,m,bgs',
            'quantity'  => 'required|numeric|min:0.01',
            'discount'  => 'nullable|numeric|min:0',
            'tax'       => 'nullable|numeric|min:0',
        ]);

        $lot  = $sale->stockLot()->with('drug')->firstOrFail();
        $drug = $lot->drug;

        // Check availability considering previous sale quantity
        if ($lot->quantity + $sale->quantity < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Not enough stock available for update.']);
        }

        // Restore previous stock before updating
        $lot->increment('quantity', $sale->quantity);

        $quantity     = $validated['quantity'];
        $costPrice    = $lot->cost_price;
        $sellingPrice = $lot->sell_price;
        $discount     = $validated['discount'] ?? 0;
        $tax          = $validated['tax'] ?? 0;

        $totalCost    = $costPrice * $quantity;
        $totalAmount  = ($sellingPrice * $quantity) - $discount + $tax;

        $sale->update([
            'unit'          => $validated['unit'],
            'quantity'      => $quantity,
            'discount'      => $discount,
            'tax'           => $tax,
            'total_cost'    => $totalCost,
            'total_amount'  => $totalAmount,
            'sale_date'     => $validated['sale_date'],
        ]);

        // Reduce stock again
        $lot->decrement('quantity', $quantity);

        // Update drug total
        $drug->update(['stock' => $drug->stockLots()->whereNull('deleted_at')->sum('quantity')]);

        return redirect()->route('sales.index')->with('success', 'Sale updated successfully.');
    }

    /**
     * Delete a sale.
     */
    public function destroy(Sale $sale)
    {
        $lot  = $sale->stockLot()->with('drug')->firstOrFail();
        $drug = $lot->drug;

        // Restore stock before deleting
        $lot->increment('quantity', $sale->quantity);

        // Update drug total
        $drug->update(['stock' => $drug->stockLots()->whereNull('deleted_at')->sum('quantity')]);

        $sale->delete();

        return redirect()->route('sales.index')->with('success', 'Sale deleted successfully.');
    }

        /**
     * Today’s sales summary.
     */
    public function today()
    {
        $rawSales = Sale::with('stockLot.drug')
            ->whereDate('sale_date', Carbon::today())
            ->orderByDesc('sale_date')
            ->get();
    
        // ✅ Calculate totals
        $totalAmount     = $rawSales->sum('total_amount');
        $totalCost       = $rawSales->sum('total_cost');
        $totalProfit     = $rawSales->sum(fn ($s) => $s->total_amount - $s->total_cost);
        $unitsSold       = $rawSales->sum('quantity');
        // ✅ Cash sales: exclude those with a credit relation
        $totalCashSales  = $rawSales->filter(fn($s) => !$s->credit)->sum('total_amount');
    
        $summary = [
            'total_amount'     => $totalAmount,
            'total_cost'       => $totalCost,
            'total_profit'     => $totalProfit,
            'units_sold'       => $unitsSold,
            'total_cash_sales' => $totalCashSales, // ✅ guaranteed key
        ];
    
        $perPage = max($rawSales->count(), 1); // avoid zero
    
        $sales = new LengthAwarePaginator(
            $rawSales,
            $rawSales->count(),
            $perPage,
            request()->input('page', 1),
            ['path' => url()->current(), 'query' => request()->query()]
        );
    
        return view('sales.history', compact('sales', 'summary'));
    }
    
    /**
     * Sales history.
     */
    public function history(Request $request)
    {
        // Base query with relationships
        $baseQuery = Sale::with(['stockLot.drug', 'user']);
    
        // Apply custom date range filter if provided
        if ($request->filled('from') && $request->filled('to')) {
            $baseQuery->whereBetween('sale_date', [$request->from, $request->to]);
        }
    
        // Paginated sales list
        $sales = (clone $baseQuery)->orderByDesc('sale_date')->paginate(30);
    
        // ✅ Calculate totals
        $totalAmount    = (clone $baseQuery)->sum('total_amount');
        $totalCost      = (clone $baseQuery)->sum('total_cost');
        $totalProfit    = (clone $baseQuery)->get()->sum(fn($s) => $s->total_amount - $s->total_cost);
        $unitsSold      = (clone $baseQuery)->sum('quantity');
    
        // ✅ Cash sales (exclude credit)
        $cashSalesQuery = (clone $baseQuery)->whereDoesntHave('credit');
        $totalCashSales = $cashSalesQuery->sum('total_amount');
    
        $summary = [
            'total_amount'     => $totalAmount,
            'total_cost'       => $totalCost,
            'total_profit'     => $totalProfit,
            'units_sold'       => $unitsSold,
            'total_cash_sales' => $totalCashSales, // ✅ guaranteed key
        ];
    
        return view('sales.history', compact('sales', 'summary'));
    }

    /**
     * Receipts index view.
     */
    public function receipts()
    {
        $sales = Sale::with(['stockLot.drug', 'user'])
            ->orderByDesc('sale_date')
            ->paginate(30);

        return view('sales.receipts', compact('sales'));
    }
}
