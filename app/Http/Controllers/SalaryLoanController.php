<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\SalaryLoan;
use App\Models\Employee;

class SalaryLoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $loans = SalaryLoan::with('employee')->get();
        return response()->json($loans);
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
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric|min:1',
            'monthly_payment' => 'required|numeric',
            'loan_type' => 'required|in:sss,pag-ibig',
            'term' => 'required|integer',
        ]);
        $employee = Employee::find($validated['employee_id']); 
        if (!$employee) {
            return response()->json(['message' => 'Employee not found'], 404);
        }
         $existingLoan = SalaryLoan::where('employee_id', $validated['employee_id'])
        ->where('loan_type', $validated['loan_type'])
        ->where('status', 'unpaid')
        ->first();
        
        if ($existingLoan) {
            return response()->json([
                'message' => 'Employee already has an unpaid loan of this type.'
            ], 400);
    
        }
        $salaryLoan = SalaryLoan::create([
            'employee_id' => $validated['employee_id'],
            'amount' => $validated['amount'],
            'balance' => $validated['amount'], 
            'monthly_payment' => $validated['monthly_payment'],
            'loan_type' => $validated['loan_type'],
            'term' => $validated['term'],
            'remaining_term' => $validated['term'],
            'status' => 'unpaid',
        ]);
        return response()->json($salaryLoan, 201);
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
