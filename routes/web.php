<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MesinController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1,login')->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1,register')->name('register.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:admin')->group(function () {
        Route::resource('service', ServiceController::class)->except(['index', 'show']);
        Route::resource('mesin', MesinController::class)->except(['index', 'show']);
        Route::delete('/customer/{customer}', [CustomerController::class, 'destroy'])->name('customer.destroy');
    });

    Route::middleware('role:admin,pekerja')->group(function () {
        Route::resource('customer', CustomerController::class)->except('destroy');
        Route::resource('mesin', MesinController::class)->only(['index', 'show']);
    });

    Route::middleware('role:admin,pekerja,customer')->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::resource('service', ServiceController::class)->only(['index', 'show']);
    });
});
    Route::get('/api/services', function () {
    return \App\Models\Service::all();
});