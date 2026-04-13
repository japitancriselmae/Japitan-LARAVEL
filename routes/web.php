<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', [ProfileController::class, 'index'])->name('profile.index');
Route::post('/store', [ProfileController::class, 'store'])->name('profile.store');
Route::post('/clear', [ProfileController::class, 'clear'])->name('profile.clear');