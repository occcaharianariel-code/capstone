<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryLoan extends Model
{
    protected $fillable = [
        'employee_id',
        'amount',
        'balance',
        'monthly_payment',
        'loan_type',
        'term',
        'remaining_term',
        'status'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
