<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use Inertia\Inertia;

// Route::get('/', function () {
//     return Inertia::render('Home');
// });
// Route::get('/dashboard', function () {
//     return Inertia::render('Dashboard');
// });
// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/', function () {
//     return redirect()->route('products.index');
// });
// Route::resource('products', ProductController::class);
Route::get('/products', [ProductController::class, 'index'])->name('products.index');