<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// A single sign-in form accepts either the email address or the username.
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('login.attempt');
});

// POST-only logout invalidates the session and the remember-me cookie.
Route::middleware('auth')->post('logout', [LoginController::class, 'logout'])->name('logout');
