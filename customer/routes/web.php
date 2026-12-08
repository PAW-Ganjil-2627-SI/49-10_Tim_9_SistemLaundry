<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Semua user yang sudah login (admin maupun user biasa) bisa melihat daftar & detail
Route::middleware(['role'])->group(function () {
    Route::get('/customer', [CustomerController::class, 'index'])->name('customer.index');
});

// Hanya admin yang bisa Create, Store, Edit, Update, Delete
Route::middleware(['role:admin'])->group(function () {
    Route::get('/customer/create', [CustomerController::class, 'create'])->name('customer.create');
    Route::post('/customer', [CustomerController::class, 'store'])->name('customer.store');
    Route::get('/customer/{customer}/edit', [CustomerController::class, 'edit'])->name('customer.edit');
    Route::put('/customer/{customer}', [CustomerController::class, 'update'])->name('customer.update');
    Route::delete('/customer/{customer}', [CustomerController::class, 'destroy'])->name('customer.destroy');
});

// Taruh rute show setelah /customer/create agar kata "create" tidak dianggap sebagai {customer}
Route::middleware(['role'])->group(function () {
    Route::get('/customer/{customer}', [CustomerController::class, 'show'])->name('customer.show');
});