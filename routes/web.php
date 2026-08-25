<?php

use App\Http\Controllers\SwapController;
use App\Http\Controllers\WithdrawalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Anonymous Multi-Chain Crypto Swapping Service
|--------------------------------------------------------------------------
*/

Route::get('/', [SwapController::class, 'index'])->name('swap.index');
Route::get('/swaps', [SwapController::class, 'list'])->name('swap.list');
Route::get('/gas-wallets', [SwapController::class, 'gasWallets'])->name('swap.gas-wallets');
Route::post('/api/gas-wallets/balance', [SwapController::class, 'gasWalletBalance'])->name('swap.gas-wallets.balance');
Route::post('/api/quote', [SwapController::class, 'quote'])->name('swap.quote');
Route::post('/api/validate-address', [SwapController::class, 'validateAddress'])->name('swap.validate-address');
Route::post('/api/swaps', [SwapController::class, 'store'])->name('swap.store');
Route::get('/swap/{uuid}', [SwapController::class, 'show'])->name('swap.show');
Route::get('/api/swaps/{uuid}/status', [SwapController::class, 'status'])->name('swap.status');
Route::post('/api/swaps/{uuid}/check', [SwapController::class, 'checkNow'])->name('swap.check');

// Master Wallets & Token Withdrawal Console
Route::get('/master-wallets/withdraw', [WithdrawalController::class, 'index'])->name('admin.withdraw');
Route::post('/api/master-wallets/balance', [WithdrawalController::class, 'getBalance'])->name('admin.withdraw.balance');
Route::post('/api/master-wallets/withdraw', [WithdrawalController::class, 'withdraw'])->name('admin.withdraw.execute');

