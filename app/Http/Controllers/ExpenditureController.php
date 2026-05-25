<?php

namespace App\Http\Controllers;

use App\Models\Expenditure;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenditureController extends Controller
{
    /**
     * Show the form to add a new expense.
     */
    public function create()
    {
        $categories = ExpenseCategory::all();
        return view('expenditures.create', compact('categories'));
    }

    /**
     * Store a new expense in the database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:150',
            'category_id'   => 'required|exists:expense_categories,id',
            'amount'        => 'required|numeric|min:0',
            'date_incurred' => 'required|date',
            'paid_to'       => 'nullable|string|max:150',
            'notes'         => 'nullable|string',
        ]);

        Expenditure::create([
            'title'         => $request->title,
            'category_id'   => $request->category_id,
            'amount'        => $request->amount,
            'date_incurred' => $request->date_incurred,
            'paid_to'       => $request->paid_to,
            'notes'         => $request->notes,
            'created_by'    => Auth::id(),
        ]);

        return redirect()->route('expenditures.history')
                         ->with('success', 'Expense recorded successfully.');
    }

    /**
     * Show expense history with filters, summaries, and pagination.
     */
    public function history(Request $request)
    {
        $query = Expenditure::with('category', 'user')
            ->orderBy('date_incurred', 'desc');

        // Apply date filters if provided
        if ($request->filled('from')) {
            $query->whereDate('date_incurred', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('date_incurred', '<=', $request->to);
        }

        // Paginate results
        $expenditures = $query->paginate(15);

        // Summary calculations (based on filtered query)
        $summaryQuery = clone $query;
        $allFiltered = $summaryQuery->get();

        $summary = [
            'total_expenses'   => $allFiltered->sum('amount'),
            'average_expense'  => $allFiltered->avg('amount') ?? 0,
            'highest_expense'  => $allFiltered->max('amount') ?? 0,
            'lowest_expense'   => $allFiltered->min('amount') ?? 0,
            'count'            => $allFiltered->count(),
        ];

        return view('expenditures.history', compact('expenditures', 'summary'));
    }
}
