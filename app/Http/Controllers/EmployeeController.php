<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees.
     */
    public function index(Request $request)
    {
        // Paginate employees list
        $employees = Employee::orderBy('hire_date', 'desc')
            ->paginate(15);

        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Store a newly created employee in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'full_name'    => 'required|string|max:150',
            'email'        => 'required|email|unique:employees,email',
            'phone_number' => 'nullable|string|max:50|unique:employees,phone_number',
            'position'     => 'required|string|max:100',
            'hire_date'    => 'required|date',
            'status'       => 'required|in:active,inactive,terminated',
        ]);

        Employee::create([
            'full_name'    => $request->full_name,
            'email'        => $request->email,
            'phone_number' => $request->phone_number,
            'position'     => $request->position,
            'hire_date'    => $request->hire_date,
            'status'       => $request->status,
        ]);

        return redirect()->route('employees.index')
                         ->with('success', 'Employee added successfully.');
    }
    
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,terminated',
        ]);
    
        $employee = Employee::findOrFail($id);
        $employee->status = $request->status;
        $employee->save();
    
        return redirect()->route('employees.index')
                         ->with('success', 'Employee status updated successfully.');
    }

}
