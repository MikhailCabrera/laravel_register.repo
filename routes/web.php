<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;

// Change homepage to show registration form
Route::get('/', [RegistrationController::class, 'showRegistrationForm']);

// Keep these routes as well
Route::get('/register', [RegistrationController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register', [RegistrationController::class, 'processRegistration'])->name('register.submit');
