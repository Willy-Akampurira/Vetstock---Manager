<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Credit;
use App\Models\CreditPayment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CreditController extends Controller
{
    /**
     * Display a listing of all credits with filters and summary KPIs.
     */
    public function index(Request $request)
    {
        // Handle filters
        $from = $request->input('from');
        $to   = $request->input('to');

        $query = Credit::with(['customer', 'sale', 'payments'])->latest();

        if ($from && $to) {
            $query->whereBetween('created_at', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay()
            ]);
        }

        $credits = $query->paginate(20);

        // === Summary KPIs ===
        $summary = [
            // Total credits issued in the filtered range (or all if no filter)
            'total_credits' => $query->count(),

            // Total amount due (credit sales issued)
            'total_amount_due' => $query->sum('amount_due'),

            // Total amount paid (repayments recorded)
            'total_amount_paid' => $query->sum('amount_paid'),

            // Outstanding balance (open credits only)
            'outstanding_balance' => $query->where('status', 'open')->sum('balance'),

            // Settled credits (closed)
            'settled_credits' => $query->where('status', 'closed')->count(),
        ];

        return view('credits.index', compact('credits', 'summary'));
    }

        /**
     * Show repayment form (GET) or process repayment if query params are provided.
     */
    public function repay(Request $request, int $creditId)
    {
        $credit = Credit::findOrFail($creditId);
    
        // If no amount provided, just show the repayment form page
        if (!$request->has('amount')) {
            return view('credits.repay', compact('credit'));
        }
    
        // ✅ Block repayment if credit is closed or balance is zero
        if ($credit->status === 'closed' || $credit->balance <= 0) {
            return redirect()
                ->route('credits.index')
                ->with('error', 'This credit cannot be repaid.');
        }
    
        // Validate repayment input
        $request->validate([
            'amount'         => ['required','numeric','min:1'],
            'payment_method' => ['required','in:cash,mobile_money,bank,other'],
            'notes'          => ['nullable','string','max:500'],
        ]);
    
        try {
            // Record repayment in CreditPayment table only
            CreditPayment::create([
                'credit_id'      => $credit->id,
                'payment_date'   => Carbon::now(),
                'amount'         => $request->amount,
                'payment_method' => $request->payment_method,
                'notes'          => $request->notes,
            ]);
    
            // Update credit balance
            $credit->amount_paid = ($credit->amount_paid ?? 0) + $request->amount;
            $credit->balance     = max(0, $credit->amount_due - $credit->amount_paid);
    
            if ($credit->balance <= 0) {
                $credit->status = 'closed';
            }
    
            $credit->save();
    
            return redirect()
                ->route('credits.index')
                ->with('success', 'Repayment recorded successfully.');
        } catch (\Throwable $e) {
            Log::error("Repay failed for credit {$creditId}: ".$e->getMessage());
            return redirect()
                ->route('credits.index')
                ->with('error', 'Failed to record repayment.');
        }
    }

    /**
     * Delete a credit record (GET).
     */
    public function destroy(int $creditId)
    {
        try {
            $credit = Credit::findOrFail($creditId);
            $credit->delete();

            return redirect()
                ->route('credits.index')
                ->with('success', 'Credit deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Delete failed: '.$e->getMessage());
            return redirect()
                ->route('credits.index')
                ->with('error', 'Failed to delete credit.');
        }
    }
}
