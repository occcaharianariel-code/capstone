<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [ 
    'employee_identification',
    'first_name', 
    'middle_name',
    'last_name',
    'position',
    'branch',
    'hire_date',
    'status'
    ];
    
public function employee_detail()
    {
        return $this->hasOne(EmployeeDetail::class);
    }
public function salary_loans()
    {
        return $this->hasMany(SalaryLoan::class);
    }
    
}
