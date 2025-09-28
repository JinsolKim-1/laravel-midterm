<?php

use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

 Route::redirect('/','/home');

 Route::get('/home', [CustomerController::class,'showAllCustomers'])->name('home');

 Route::post('/saveCustomer', [CustomerController::class,'saveCustomer'])->name('saveCustomer');

 Route::delete('/customerDelete/{PersonID}',[CustomerController::class,'deleteCustomer'])->name('customerDelete');

 Route::get('/customerEdit/{PersonID}',[CustomerController::class,'editCustomer'])->name('customerEdit');

 Route::put('/UpdateEdit/{PersonID}',[CustomerController::class,'saveEdits'])->name('saveEdits');