<?php

namespace App\Http\Controllers;

use App\Models\SalaryStructure;
use App\Models\Employee;
use Illuminate\Http\Request;

class SalaryStructureController extends Controller
{
    /**
     * Display a listing of salary structures.
     */
    public function index(Request $request)
    {
        // Load salary structures with employee relation
        $salaryStructures = SalaryStructure::with('employee')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('salary-structures.index', compact('salaryStructures'));
    }

    /**
     * Show the form for creating a new salary structure.
     */
    public function create()
    {
        // Fetch employees to assign salary structure
        $employees = Employee::orderBy('full_name')->get();

        return view('salary-structures.create', compact('employees'));
    }

    /**
     * Store a newly created salary structure in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id|unique:salary_structures,employee_id',
            'basic'       => 'required|numeric|min:0',
            'allowances'  => 'nullable|numeric|min:0',
            'deductions'  => 'nullable|numeric|min:0',
        ]);

        SalaryStructure::create([
            'employee_id' => $request->employee_id,
            'basic'       => $request->basic,
            'allowances'  => $request->allowances ?? 0,
            'deductions'  => $request->deductions ?? 0,
        ]);

        return redirect()->route('salary-structures.index')
                         ->with('success', 'Salary structure set successfully.');
    }
}
