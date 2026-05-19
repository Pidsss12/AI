<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AIController;

Route::get('/', [AIController::class, 'index'])->name('dashboard');
Route::post('/api-key', [AIController::class, 'setApiKey'])->name('api-key.set');
Route::post('/generate/{tool}', [AIController::class, 'generate'])->name('generate');
