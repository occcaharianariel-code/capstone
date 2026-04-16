<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeDetail extends Model
{
    protected $fillable = [
        'employee_id',
        'salary_rate',
        'allowance',
        'sss_number',
        'pagibig_number',
        'sss_deduction',
        'pagibig_deduction'
    ];



    public function employee()
        {
            return $this->belongsTo(Employee::class);
        }
}