<?php

namespace App\Http\Controllers;

use App\Models\Receipt;
use App\Models\Sale;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReceiptController extends Controller
{
    /**
     * Display a listing of receipts.
     */
    public function index()
    {
        $receipts = Receipt::withCount('sales')
            ->orderByDesc('issued_at')
            ->paginate(20);

        return view('receipts.index', compact('receipts'));
    }

    /**
     * Show the form for creating a new receipt (select sales).
     */
    public function create()
    {
        $sales = Sale::whereNull('receipt_id')
            ->with('drug')
            ->orderByDesc('sale_date')
            ->paginate(20);

        return view('receipts.create', compact('sales'));
    }

    /**
     * Store a newly created receipt in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sale_ids'   => ['required', 'array', 'min:1'],
            'sale_ids.*' => ['integer', 'exists:sales,id'],
        ]);

        return DB::transaction(function () use ($validated) {
            $sales = Sale::whereIn('id', $validated['sale_ids'])->get();

            // Compute totals
            $totalAmount   = $sales->sum('total_amount');
            $totalDiscount = $sales->sum('discount');
            $totalTax      = $sales->sum('tax');
            $unitsSold     = $sales->sum('quantity');

            // Generate receipt number
            $lastNo = Receipt::orderByDesc('id')->value('receipt_no');
            $nextNo = str_pad((int)$lastNo + 1, 6, '0', STR_PAD_LEFT);

            // Create receipt
            $receipt = Receipt::create([
                'receipt_no'     => $nextNo,
                'issued_at'      => now(),
                'total_amount'   => $totalAmount,
                'total_discount' => $totalDiscount,
                'total_tax'      => $totalTax,
                'units_sold'     => $unitsSold,
            ]);

            // Link sales to receipt
            Sale::whereIn('id', $sales->pluck('id'))
                ->update(['receipt_id' => $receipt->id]);

            // Attach current settings to receipt (pivot table)
            $settings = Setting::whereIn('key', [
                'receipt_business',
                'receipt_contact',
                'receipt_address',
                'receipt_footer',
                'currency_symbol',
            ])->pluck('id', 'key')->toArray();

            if (!empty($settings)) {
                $receipt->settings()->attach(array_values($settings));
            }

            return redirect()->route('receipts.show', $receipt->id)
                             ->with('success', 'Receipt generated successfully.');
        });
    }

    /**
     * Display the specified receipt.
     */
    public function show(Receipt $receipt)
    {
        $receipt->load('sales.drug', 'settings');
        return view('receipts.show', compact('receipt'));
    }
    
    /**
     * Print the specified receipt (with settings).
     */
    public function print(Receipt $receipt)
    {
        $receipt->load('sales.drug', 'settings');

        // Resolve values from attached settings (pivot)
        $receiptBusiness = optional($receipt->settings->firstWhere('key', 'receipt_business'))->value;
        $receiptContact  = optional($receipt->settings->firstWhere('key', 'receipt_contact'))->value;
        $receiptAddress  = optional($receipt->settings->firstWhere('key', 'receipt_address'))->value;
        $receiptFooter   = optional($receipt->settings->firstWhere('key', 'receipt_footer'))->value;
        $currencySymbol  = optional($receipt->settings->firstWhere('key', 'currency_symbol'))->value;

        return view('receipts.print', [
            'receipt'        => $receipt,
            'receiptBusiness'=> $receiptBusiness,
            'receiptContact' => $receiptContact,
            'receiptAddress' => $receiptAddress,
            'receiptFooter'  => $receiptFooter,
            'currencySymbol' => $currencySymbol,
        ]);
    }
}
