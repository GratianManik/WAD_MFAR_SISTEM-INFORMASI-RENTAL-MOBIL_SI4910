<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BengkelController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\PaketRentalController;
use App\Http\Controllers\SewaController;
use App\Models\Bengkel;
use App\Models\Driver;
use App\Models\Kendaraan;
use App\Models\PaketRental;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::view('/driver', 'admin.placeholder', ['title' => 'Driver'])->name('driver.index');
    Route::view('/paket-rental', 'admin.placeholder', ['title' => 'Paket Rental'])->name('paket.index');
    Route::view('/settings', 'admin.placeholder', ['title' => 'Settings'])->name('settings');
    Route::view('/kontak', 'admin.placeholder', ['title' => 'Kontak'])->name('kontak');

    Route::redirect('/kendaraan', '/admin/kendaraan/create')->name('kendaraan.index');
    Route::resource('kendaraan', KendaraanController::class)->except(['index', 'show']);
});

// User
// User
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [SewaController::class, 'index'])
        ->name('user.dashboard');

    Route::prefix('sewa')->name('sewa.')->group(function () {
        Route::get('/', [SewaController::class, 'index'])
            ->name('index');

        Route::get('/riwayat', [SewaController::class, 'riwayat'])
            ->name('riwayat');

        Route::get('/{kendaraan}', [SewaController::class, 'show'])
            ->name('show');

        Route::post('/{kendaraan}', [SewaController::class, 'store'])
            ->name('store');
    });
});

// Data master
Route::middleware('auth')->group(function () {
    Route::get('/paket', [PaketRentalController::class, 'index'])->name('paket.index');

    Route::middleware('role:admin')->group(function () {
        Route::resource('paket', PaketRentalController::class)->parameters(['paket' => 'paket'])->except(['index', 'show']);
        Route::resource('bengkel', BengkelController::class)->except(['index', 'show']);
        Route::resource('drivers', DriverController::class);
    });

    Route::middleware('role:admin,staff')->group(function () {
        Route::resource('bengkel', BengkelController::class)->only(['index', 'show']);
    });
});

// API (hanya admin)
Route::middleware(['auth', 'role:admin'])->prefix('api')->group(function () {
    Route::get('/kendaraan', fn () => Kendaraan::all());
    Route::get('/paket', fn () => PaketRental::all());
    Route::get('/bengkel', fn () => Bengkel::all());
    Route::get('/drivers', [DriverController::class, 'apiIndex'])->name('api.drivers');
});