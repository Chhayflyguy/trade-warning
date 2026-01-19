<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route('trades.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Trading Journal Routes
    Route::get('/trades', [App\Http\Controllers\TradeController::class, 'index'])->name('trades.index');
    Route::get('/trades/create', [App\Http\Controllers\TradeController::class, 'create'])->name('trades.create');
    Route::post('/trades', [App\Http\Controllers\TradeController::class, 'store'])->name('trades.store');
    Route::get('/trades/{trade}/edit', [App\Http\Controllers\TradeController::class, 'edit'])->name('trades.edit');
    Route::put('/trades/{trade}', [App\Http\Controllers\TradeController::class, 'update'])->name('trades.update');
    Route::delete('/trades/{trade}', [App\Http\Controllers\TradeController::class, 'destroy'])->name('trades.destroy');
    Route::get('/trades/{trade}', [App\Http\Controllers\TradeController::class, 'show'])->name('trades.show');
    Route::get('/trades/export/{account}', [App\Http\Controllers\TradeController::class, 'export'])->name('trades.export');

    // Account Routes
    Route::get('/accounts/create', [App\Http\Controllers\AccountController::class, 'create'])->name('accounts.create');
    Route::post('/accounts', [App\Http\Controllers\AccountController::class, 'store'])->name('accounts.store');
});

require __DIR__.'/auth.php';
