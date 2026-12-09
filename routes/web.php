<?php

use App\Http\Controllers\DailyCollection;
use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/debtors');

Route::resource('debtors', DebtorController::class)->only(['index', 'show']);
Route::resource('loans', LoanController::class)->only(['index', 'show']);
Route::get('daily-collection', [DailyCollection::class, 'index'])->name('daily-collection.index');
