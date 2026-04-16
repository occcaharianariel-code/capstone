<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
         $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'loan_type' => 'required|in:sss,pag-ibig',
            'monthly_payment' => 'required|numeric',
            'term' => 'required|integer',
            // 'balance' => 'required|numeric',
            // 'status' => 'required|string|max:50',
            'amount' => 'required|numeric|min:1',
            'user_id' => 'required|exists:users,id',
        ]);
        $loan = Loan::create([
            'employee_id' => $request->employee_id,
            'loan_type' => $request->loan_type,
            'amount' => $request->amount,
            'monthly_payment' => $request->monthly_payment,
            'term' => $request->term,
            'remaining_term' => $request->term,
            'balance' => $request->amount,
            'status' => 'unpaid',
            'user_id' => $request->user_id
        ]);
        return response()->json($loan, 201);
        // return response()->json(['message' => 'Loan created successfully']);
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
