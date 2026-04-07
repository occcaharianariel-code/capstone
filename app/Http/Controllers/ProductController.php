<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Inventory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\EmployeesImport;
use App\Imports\ProductImport;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Validators\ValidationException;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Variant::with('product')->get();
        return response()->json($products, 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    
// ang product naay multiple variant ug naay mga product nga same variant description, then every time naay new product naay new row nga para sa variant.
public function store(Request $request) 
{
    // 1️⃣ Product
    $product = Product::firstOrCreate([
        'product_name' => $request->product_name
    ]);

    // 2️⃣ Validation
    $validator = Validator::make($request->all(), [
        'description' => [
            'required',
            'string',
            Rule::unique('variants')->where(function ($query) use ($product) {
                return $query->where('product_id', $product->id);
            }),
        ],
        'reorder_level' => 'required|numeric',
        'cost_price' => 'required|numeric',
        'selling_price' => 'required|numeric',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    // 3️⃣ Create Variant (always new because unique per product)
    $variant = Variant::create([
        'product_id' => $product->id,
        'description' => $request->description,
        'cost_price' => $request->cost_price,
        'selling_price' => $request->selling_price,
        'profit' => $request->selling_price - $request->cost_price,
        'reorder_level' => $request->reorder_level,
    ]);

    // 4️⃣ Create Inventory (ONLY ONE per variant)
    // Inventory::create([
    //     'variant_id' => $variant->id,
    //     'main_branch' => 0,
    //     'lbb_branch' => 0,
    //     'elsal_branch' => 0,
    //     'total_items_added_on_inventory' => 0,
    //     'total_items_sold' => 0,
    //     'total_stocks_on_inventory' => 0,
    // ]);

    return response()->json([
        'message' => 'Product and variant created successfully',
        'data' => $variant->load('product')
    ], 201);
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
    public function update_prices(Request $request, string $id)
    {
            $validator = Validator::make($request->all(), [
                'cost_price' => 'required|numeric',
                'selling_price' => 'required|numeric',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }
            $variant = Variant::find($id);
            if (!$variant) {    
                return response()->json([
                    'message' => 'Variant not found'
                ], 404);
            }
            $variant->cost_price = $request->cost_price;
            $variant->selling_price = $request->selling_price;
            $variant->profit = $request->selling_price - $request->cost_price;
            $variant->save();           
        return response()->json([
            'message' => 'Update prices',
            // 'id' => $id,
            // 'data' => $request->all()
        ]);
    }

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

    // public function import(Request $request)
    // {
    //     $request->validate([
    //         'file' => 'required|mimes:xlsx,xls,csv'
    //     ]);

    //     Excel::import(new ProductImport, $request->file('file'));

    //     return back()->with('success', 'Excel file imported successfully!');
    // }
    public function import(Request $request)
{
    $request->validate([
        'file' => 'required|file|mimes:xlsx,xls,csv',
    ]);

    DB::beginTransaction();

    try {
        Excel::import(new ProductImport, $request->file('file'));

        DB::commit();

        return response()->json([
            'message' => 'Import successful'
        ]);

    } catch (ValidationException $e) {

        DB::rollBack();

        $errors = [];

        foreach ($e->failures() as $failure) {
            $row = $failure->row();
            $field = $failure->attribute();
            $messages = $failure->errors();

            foreach ($messages as $message) {
                $errors[] = "Row {$row}: {$field} - {$message}";
            }
        }

        // ✅ THIS WAS MISSING
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $errors
        ], 422);

    // } catch (\Exception $e) {

    //     DB::rollBack();

    //     return response()->json([
    //         'message' => 'Something went wrong',
    //         'error' => $e->getMessage()
    //     ], 500);
        }
    }
}
