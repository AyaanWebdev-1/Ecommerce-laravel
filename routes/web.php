<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/admin',function(){
   return view('admin');
});
// Route::get('/cart',CartController::class,'show');
Route::post('/',[CartController::class,'index'])->name('/cart-submit');
Route::post('/paypal',[PaymentController::class,'paypal'])->name('paypal');
Route::post('/success',[PaymentController::class,'success'])->name('success');
Route::post('/cancel',[PaymentController::class,'cancel'])->name('cancel');
