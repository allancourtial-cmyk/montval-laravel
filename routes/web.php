<?php

use App\Http\Controllers\ProjetController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('projets.index'));
Route::resource('projets', ProjetController::class)
    ->only(['index', 'show', 'create', 'store', 'destroy']);
