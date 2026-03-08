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
//public route
Route::controller(ProductController::class)->group(function(){
    Route::get('/','index')->name('index.get');
    Route::post('/product/store','store')->name('store.post');
    Route::delete('/product/delete/{id}','destroy')->name('destroy.delete');
    Route::get('/product/edit/{id}','edit')->name('edit.get');
    Route::put('/product/update/{id}','update')->name('update.put');
});

Route::get('/user',function(){
    return "សួស្តីមនុស្សលោក";
});
//protected route
Route::get('/admin-dashboard',function(){
    return "Welcome to Dashboard";
})->middleware('auth.admin');