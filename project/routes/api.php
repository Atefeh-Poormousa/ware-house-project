<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/generate-invoice/{order}', [\App\Http\Controllers\InvoiceController::class, 'generate']);

