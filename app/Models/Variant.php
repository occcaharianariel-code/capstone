<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\Inventory;

class Variant extends Model
{
    protected $fillable = [
        'product_id',
        'description',
        'cost_price',
        'selling_price',
        'profit',
        'reorder_level'
    ];
    public function product() {
        return $this->belongsTo(Product::class);
    }
    //  public function inventory() {
    //     return $this->hasOne(Variant::class);
    // }
}
