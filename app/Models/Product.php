<?php

namespace App\Models;

use App\Models\Variant;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_name'
    ];

    public function variants() {
        return $this->hasMany(Variant::class);
    }
}
