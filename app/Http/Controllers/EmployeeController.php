<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $emp = Employee::all();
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
        $request->validate([
            'first_name' => 'required|string|max:20',
            'middle_name' => 'nullable|string|max:20',
            'last_name' => 'required|string|max:20',
            'hire_date' => 'required|date',
            'position' => 'required|string|max:20',
            'branch' => 'required|string|max:20',
            'hire_date' => 'required|date',
            'employee_identification' => 'required|string|max:50|unique:employees,employee_identification'
        ]);
        $employee = Employee::create([
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'position' => $request->position,
            'branch' => $request->branch,
            'hire_date' => $request->hire_date,
            'sss_number' => $request->sss_number,
            'pag_ibig_number' => $request->pag_ibig_number,
            'employee_identification' => $request->employee_identification,
            'status' => 'active'
        ]);
        return response()->json($employee);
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
