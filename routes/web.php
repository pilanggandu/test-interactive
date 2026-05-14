<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/create-stock', [App\Http\Controllers\StockController::class, 'create'])->name('stock.create');
Route::post('/stock/store', [App\Http\Controllers\StockController::class, 'store'])->name('stock.store');
Route::get('/stock/report', [App\Http\Controllers\StockController::class, 'report'])->name('stock.report');
Route::get('/stock/report2', [App\Http\Controllers\StockController::class, 'report2'])->name('stock.report2');
