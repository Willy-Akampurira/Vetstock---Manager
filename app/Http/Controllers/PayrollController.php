<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon; // ✅ added for month formatting

class PayrollController extends Controller
{
    /**
     * Display a listing of payrolls (Payroll History).
     */
    public function history(Request $request)
    {
        $payrolls = Payroll::with('employee')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('payrolls.history', compact('payrolls'));
    }

    /**
     * Show the form for creating a new payroll.
     */
    public function create()
    {
        $employees = Employee::orderBy('full_name')->get();

        return view('payrolls.create', compact('employees'));
    }

    /**
     * Store a newly created payroll in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id'    => 'required|exists:employees,id',
            'month'          => 'required|string|max:20',
            'gross_salary'   => 'required|numeric|min:0',
            'net_salary'     => 'required|numeric|min:0',
            'remarks'        => 'nullable|string|max:255',
            'payment_status' => 'nullable|string|in:Pending,Paid',
        ]);

        Payroll::create([
            'employee_id'    => $request->employee_id,
            // ✅ Always store month as plain string like "January"
            'month'          => Carbon::parse($request->month)->format('F'),
            'gross_salary'   => $request->gross_salary,
            'net_salary'     => $request->net_salary,
            'remarks'        => $request->remarks,
            'payment_status' => $request->payment_status ?? 'Pending',
        ]);

        return redirect()->route('payrolls.history')
                         ->with('success', 'Payroll added successfully.');
    }
}
