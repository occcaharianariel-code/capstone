<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeDetail;
use App\Models\Employee;
use App\Http\Controllers\Controller;

class EmployeeDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $emp = EmployeeDetail::with('employee')->get();
        return response()->json($emp);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         // Validate input
    $validated = $request->validate([
        'employee_id' => 'required|integer',
        'salary_rate' => 'required|numeric',
        'allowance' => 'required|numeric',
        'sss_number' => 'required|string|max:50',
        'pagibig_number' => 'required|string|max:50',
        'sss_deduction' => 'required|numeric',
        'pagibig_deduction' => 'required|numeric',
    ]);

    // 🔍 Check if employee exists
    $employeeProfile = Employee::find($validated['employee_id']);

    if (!$employeeProfile) {
            return response()->json(['message' => 'Employee not found'], 404);
        }
    $employeeProfile = EmployeeDetail::create([
        'employee_id' => $validated['employee_id'],
        'salary_rate' => $validated['salary_rate'],
        'allowance' => $validated['allowance'],
        'sss_number' => $validated['sss_number'],
        'pagibig_number' => $validated['pagibig_number'],
        'sss_deduction' => $validated['sss_deduction'],
        'pagibig_deduction' => $validated['pagibig_deduction'],
    ]);

    return response()->json($employeeProfile, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
