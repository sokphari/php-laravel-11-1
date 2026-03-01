<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::controller(ProductController::class)->group(function(){
    Route::get('/','index')->name('index.get');
    Route::get('/products/create','create')->name('create.get');
    Route::post('/products/store','store')->name('store.post');
    Route::get('/product/view','show')->name('show.get');
});

// Route::get('/',[ProductController::class,'index'])->name('index.get');