<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// TODO: CHANGE GET TO POST
Route::post('/generate-invoice/{order}', [\App\Http\Controllers\InvoiceController::class, 'generate']);

