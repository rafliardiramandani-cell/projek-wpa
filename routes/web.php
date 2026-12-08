<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Dapur Rasa (Website Pemesanan Makanan)
|--------------------------------------------------------------------------
*/

// Sisi Pelanggan (Customer)
Route::get('/', [CustomerController::class, 'index'])->name('home');
Route::get('/pesanan-khusus', [CustomerController::class, 'specialOrderForm'])->name('special-order.form');
Route::post('/pesanan-khusus', [CustomerController::class, 'storeSpecialOrder'])->name('special-order.store');
Route::post('/order', [CustomerController::class, 'storeOrder'])->name('order.store');
Route::get('/tracking', [CustomerController::class, 'tracking'])->name('tracking');

// Autentikasi Pengguna (Login, Register & Logout)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Khusus Pengguna Login (Pesanan Saya)
Route::middleware('auth')->group(function () {
    Route::get('/pesanan-saya', [AuthController::class, 'myOrders'])->name('my-orders');
});

// Panel Admin dikelola sepenuhnya oleh Filament di URL: /admin
