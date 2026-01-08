<?php

use Illuminate\Support\Facades\Route;

//start-generated-resources
Route::resource('customer', App\Http\Controllers\CustomerController::class);
Route::resource('invoice_item', App\Http\Controllers\InvoiceItemController::class);
Route::resource('invoice', App\Http\Controllers\InvoiceController::class);
//end-generated-resources
