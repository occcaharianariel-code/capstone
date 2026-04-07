<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\Variant;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
// use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
// use Maatwebsite\Excel\Concerns\SkipsOnFailure;
// use Maatwebsite\Excel\Concerns\SkipsFailures;

class ProductImport implements ToModel, WithHeadingRow, WithValidation
{

    public function model(array $row)
    {
        $product = Product::firstOrCreate([
            'product_name' => $row['product_name']
        ]);

        $variant = Variant::firstOrCreate([
            'product_id' => $product->id,
            'description' => $row['description'],
        ],
        [
            'cost_price' => $row['cost_price'],
            'selling_price' => $row['selling_price'],
            'profit' =>  $row['selling_price'] - $row['cost_price'], 
            'reorder_level' => $row['reorder_level'],
        ]);      
    }
     public function rules(): array
    {
        return [
            '*.product_name'   => 'required|string|max:255',
            '*.description'    => 'required|string|max:255',
            '*.cost_price'     => 'required|numeric',
            '*.selling_price'  => 'required|numeric',
            '*.reorder_level'  => 'required|integer',
        ];
    
    }
    

    
}