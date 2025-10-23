<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;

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


Route::get('/', [InvoiceController::class, 'create'])->name('invoice.create');
Route::post('/invoice/generate', [InvoiceController::class, 'generate'])->name('invoice.generate');
// Route::post('/invoice/generate', [InvoiceController::class, 'generate'])->name('invoice.generate');
