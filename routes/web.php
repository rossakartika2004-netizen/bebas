<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\TransactionController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('books', BookController::class);
Route::resource('members', MemberController::class);

Route::prefix('transactions')->name('transactions.')->group(function () {
    Route::get('/', [TransactionController::class, 'index'])->name('index');
    Route::get('/borrow', [TransactionController::class, 'borrow'])->name('borrow');
    Route::post('/borrow', [TransactionController::class, 'storeBorrow'])->name('storeBorrow');
    Route::post('/{transaction}/return', [TransactionController::class, 'returnBook'])->name('return');
});
