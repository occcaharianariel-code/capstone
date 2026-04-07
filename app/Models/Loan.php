<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'employee_id',
        'amount',
        'loan_type',
        'monthly_payment',
        'term',
        'remaining_term',
        'balance',
        'status',
        'user_id'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
     public function user()
    {
        return $this->belongsTo(User::class);
    }
}
