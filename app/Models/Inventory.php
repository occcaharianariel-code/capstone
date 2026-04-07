<?php

namespace App\Models;

use App\Models\Variant;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = [
        'variant_id',
        'main_branch',
        'lbb_branch',
        'elsal_branch',
        'total_items_added_on_inventory',
        'total_items_sold',
        'total_stocks_on_inventory',
    ];

    public function variant()
    {
        return $this->belongsTo(Variant::class);
    }
    
}
