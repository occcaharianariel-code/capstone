<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\CashAdvanceController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Route::apiResource('products', [ProductController::class]);
Route::apiResource('products', ProductController::class);
Route::apiResource('employees', EmployeeController::class);
Route::apiResource('inventories', InventoryController::class);
Route::apiResource('cash-advances', CashAdvanceController::class);
Route::apiResource('loans', LoanController::class);
// Route::post('/import-employees', [EmployeeController::class, 'import']);
Route::post('/import-products', [ProductController::class, 'import']);
// Route::post('/import-products', [ProductImportController::class, 'import']);
// Route::post('add_cashier', AuthController::class)
Route::post('add_secretary', [AuthController::class, 'add_secretary']); 
Route::put('update_prices/{id}', [ProductController::class, 'update_prices']); 