<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontendController;
use App\Http\Controllers\AuthController;


// Route::get("/", function(){
//     return view('welcome');
// });

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register/action', [AuthController::class, 'actionregister'])->name('actionregister');

Route::get('/', [frontendController::class, 'index'])->name('frontend.index');
Route::get('/product/{id}', [frontendController::class, 'product'])->name('frontend.product');
Route::get('/categories/{id}', [frontendController::class, 'categories'])->name('frontend.categories');
// Route::get('/product/get_form', [frontendController::class, 'get_form'])->name('prod.get_form');
// Route::get('/search/{id}', [frontendController::class, 'search'])->name('frontend.search');
Route::get('/search', [frontendController::class, 'search'])->name('products.search');

Route::get('/product/get_form/{id}', [frontendController::class, 'get_form'])->name('prod.get_form');
Route::get('/product/get_data/{id}', [frontendController::class, 'get_data'])->name('prod.get_data');

Route::post('/file/store', [frontendController::class, 'file_store'])->name('frontend.file_store');
