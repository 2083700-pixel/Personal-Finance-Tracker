<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\TransactionController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [PagesController::class, 'index'])->name('personalFinanceTracker');
Route::post('/add-transaction', [TransactionController::class, 'addTransaction'])->name('addTransaction');
Route::get('/fetch-income-expense', [TransactionController::class, 'fetchTransactions'])->name('fetchTransactions');
Route::get('/get-transaction-details', [TransactionController::class, 'getTransactionDetails']);
Route::post('/edit-transaction', [TransactionController::class, 'editTransaction']);
Route::get('/delete-transaction', [TransactionController::class, 'deleteTransaction']);
