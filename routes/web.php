<?php

use App\Http\Controllers\OfficeTransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [OfficeTransactionController::class, 'index'])->name('office-transactions.index');
Route::get('/transactions/create', [OfficeTransactionController::class, 'create'])->name('office-transactions.create');
Route::post('/transactions', [OfficeTransactionController::class, 'store'])->name('office-transactions.store');
