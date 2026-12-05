<?php

use App\Http\Controllers\TenseLockController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TenseLockController::class, 'index'])->name('tense-lock.index');
Route::post('/api/leaderboard', [TenseLockController::class, 'storeScore'])->name('tense-lock.score.store');
Route::delete('/api/leaderboard', [TenseLockController::class, 'resetLeaderboard'])->name('tense-lock.score.reset');
