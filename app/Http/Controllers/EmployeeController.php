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
        //Check kung existing na ba ang employee
        $existingEmployee = Employee::where('first_name', $request->first_name)
            ->where('last_name', $request->last_name)
            ->where('middle_name', $request->middle_name)
            ->first();

        if ($existingEmployee) {
            return response()->json([
                'message' => 'Employee already exists'
            ], 409);
        }
        $request->validate([
            'last_name' => 'required|string|min:2|max:50',
            'first_name' => 'required|string|min:3|max:50',
            'middle_name' => 'nullable|string|max:50',

            'salary_rate' => 'required|numeric|min:0',
            'hire_date' => 'required|date',

            'sss_number' => 'nullable|string|max:20',
            'pag_ibig_number' => 'nullable|string|max:20',

            'position' => 'required|string|max:20',
            'branch' => 'required|string|max:20',
            'user_id' => 'required|exists:users,id',
        ]);
        $employee = Employee::create([
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'salary_rate' => $request->salary_rate,
            'hire_date' => $request->hire_date,
            'sss_number' => $request->sss_number,
            'pag_ibig_number' => $request->pag_ibig_number,
            'position' => $request->position,
            'branch' => $request->branch,
            'user_id' => $request->user_id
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
