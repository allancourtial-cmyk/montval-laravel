<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjetController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('projets.index'));
    Route::resource('projets', ProjetController::class)
        ->only(['index', 'show', 'create', 'store', 'destroy']);
});
