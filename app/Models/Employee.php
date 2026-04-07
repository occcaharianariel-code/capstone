<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
    'first_name', 
    'middle_name', 
    'last_name', 
    'salary_rate', 
    'sss_number', 
    'pag_ibig_number', 
    'position',
    'branch',
     'hire_date',
     'user_id'
    ];
    
public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
    
}
