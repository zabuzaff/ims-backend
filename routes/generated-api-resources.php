<?php

use Illuminate\Support\Facades\Route;

//start-generated-resources
Route::resource('customer', App\Http\Controllers\CustomerApiController::class);
Route::resource('invoice_item', App\Http\Controllers\InvoiceItemApiController::class);
Route::resource('invoice', App\Http\Controllers\InvoiceApiController::class);
//end-generated-resources
