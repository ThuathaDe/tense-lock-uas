<?php

use App\Http\Controllers\TenseLockController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TenseLockController::class, 'index'])->name('tense-lock.index');
Route::post('/api/leaderboard', [TenseLockController::class, 'storeScore'])->name('tense-lock.score.store');
Route::delete('/api/leaderboard', [TenseLockController::class, 'resetLeaderboard'])->name('tense-lock.score.reset');

use Illuminate\Support\Facades\Artisan;

Route::get('/setup-db', function () {
    Artisan::call('migrate', ['--force' => true]);
    Artisan::call('db:seed', ['--force' => true]);
    return 'Migrasi & Seeder berhasil! Silakan kembali ke halaman utama.';
});

