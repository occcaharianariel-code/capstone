<?php

namespace App\Http\Controllers;

use App\Models\CashAdvance;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CashAdvanceController extends Controller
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
        $existing = CashAdvance::where('employee_id', $request->employee_id)
            ->where('balance', '>=', 500)
            ->exists();
        if ($existing) {
            return response()->json([
                'message' => 'Employee still has an active cash advance.'
            ], 400);
        }
         $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric|min:1'
        ]);
        $cash_advance = CashAdvance::create([
            'employee_id' => $request->employee_id,
            'amount' => $request->amount,
            'balance' => $request->amount,
            'user_id' => $request->user_id
        ]);
        return response()->json($cash_advance, 201);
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
