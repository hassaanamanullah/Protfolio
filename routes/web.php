<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;

Route::get('/profile', [ProfileController::class, 'index']);
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
