<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\receipt;

class SettingController extends Controller
{
    /**
     * Show Shop Information settings form.
     */
    public function shop()
    {
        return view('settings.shop', [
            'shopName'    => Setting::where('key', 'shop_name')->value('value'),
            'shopAddress' => Setting::where('key', 'shop_address')->value('value'),
            'shopContact' => Setting::where('key', 'shop_contact')->value('value'),
            // Removed shopLogo
        ]);
    }
    
    /**
     * Update Shop Information settings.
     */
    public function updateShop(Request $request)
    {
        $request->validate([
            'shop_name'    => 'nullable|string|max:255',
            'shop_address' => 'nullable|string|max:255',
            'shop_contact' => 'nullable|string|max:255',
            // ✅ Removed shop_logo validation
        ]);
    
        if ($request->filled('shop_name')) {
            Setting::updateOrCreate(['key' => 'shop_name'], ['value' => $request->shop_name]);
        }
    
        if ($request->filled('shop_address')) {
            Setting::updateOrCreate(['key' => 'shop_address'], ['value' => $request->shop_address]);
        }
    
        if ($request->filled('shop_contact')) {
            Setting::updateOrCreate(['key' => 'shop_contact'], ['value' => $request->shop_contact]);
        }
    
        // Removed all logo handling
    
        return redirect()->route('settings.shop')->with('success', 'Shop information updated successfully.');
    }

    /**
     * Show Tax settings form.
     */
    public function tax()
    {
        return view('settings.tax', [
            'taxRate'      => Setting::where('key', 'tax_rate')->value('value'),
            'taxInclusive' => Setting::where('key', 'tax_inclusive')->value('value'),
        ]);
    }

    /**
     * Update Tax settings.
     */
    public function updateTax(Request $request)
    {
        $request->validate([
            'tax_rate'      => 'nullable|numeric|min:0',
            'tax_inclusive' => 'nullable|boolean',
        ]);

        if ($request->filled('tax_rate')) {
            Setting::updateOrCreate(['key' => 'tax_rate'], ['value' => $request->tax_rate]);
        }

        if ($request->has('tax_inclusive')) {
            Setting::updateOrCreate(['key' => 'tax_inclusive'], ['value' => $request->tax_inclusive]);
        }

        return redirect()->route('settings.tax')->with('success', 'Tax settings updated successfully.');
    }

    /**
     * Show Currency settings form.
     */
    public function currency()
    {
        return view('settings.currency', [
            'currencyCode'   => Setting::where('key', 'currency_code')->value('value'),
            'currencySymbol' => Setting::where('key', 'currency_symbol')->value('value'),
        ]);
    }

    /**
     * Update Currency settings.
     */
    public function updateCurrency(Request $request)
    {
        $request->validate([
            'currency_code'   => 'nullable|string|max:10',
            'currency_symbol' => 'nullable|string|max:10',
        ]);

        if ($request->filled('currency_code')) {
            Setting::updateOrCreate(['key' => 'currency_code'], ['value' => $request->currency_code]);
        }

        if ($request->filled('currency_symbol')) {
            Setting::updateOrCreate(['key' => 'currency_symbol'], ['value' => $request->currency_symbol]);
        }

        return redirect()->route('settings.currency')->with('success', 'Currency settings updated successfully.');
    }

        /**
     * Show Receipt settings form.
     */
    public function receipt()
    {
        return view('settings.receipt', [
            'receiptFooter'   => Setting::where('key', 'receipt_footer')->value('value'),
            'receiptContact'  => Setting::where('key', 'receipt_contact')->value('value'),
            'receiptAddress'  => Setting::where('key', 'receipt_address')->value('value'),
            'receiptBusiness' => Setting::where('key', 'receipt_business')->value('value'),
        ]);
    }
    
    /**
     * Update Receipt settings.
     */
    public function updateReceipt(Request $request)
    {
        $request->validate([
            'receipt_footer'   => 'nullable|string|max:255',
            'receipt_contact'  => 'nullable|string|max:255',
            'receipt_address'  => 'nullable|string|max:255',
            'receipt_business' => 'nullable|string|max:255',
        ]);
    
        if ($request->filled('receipt_footer')) {
            Setting::updateOrCreate(['key' => 'receipt_footer'], ['value' => $request->receipt_footer]);
        }
    
        if ($request->filled('receipt_contact')) {
            Setting::updateOrCreate(['key' => 'receipt_contact'], ['value' => $request->receipt_contact]);
        }
    
        if ($request->filled('receipt_address')) {
            Setting::updateOrCreate(['key' => 'receipt_address'], ['value' => $request->receipt_address]);
        }
    
        if ($request->filled('receipt_business')) {
            Setting::updateOrCreate(['key' => 'receipt_business'], ['value' => $request->receipt_business]);
        }
    
        return redirect()->route('settings.receipt')->with('success', 'Receipt settings updated successfully.');
    }
}
