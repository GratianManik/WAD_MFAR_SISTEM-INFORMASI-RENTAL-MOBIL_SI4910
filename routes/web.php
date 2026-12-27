<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BengkelController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\PaketRentalController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SewaController;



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

Route::middleware('auth')->group(function () {

    Route::get('/paket', [PaketRentalController::class, 'index'])->name('paket.index');
    Route::middleware('role:admin')->group(function () {
        Route::resource('paket', PaketRentalController::class)->parameters(['paket' => 'paket'])->except(['index', 'show']);
        Route::resource('bengkel', BengkelController::class)->except(['index', 'show']);
        Route::resource('drivers', DriverController::class);
        Route::get('/api/drivers', [DriverController::class, 'apiIndex'])->name('api.drivers');
    });
    Route::middleware('role:admin,staff')->group(function () {
        Route::resource('bengkel', BengkelController::class)->only(['index', 'show']);
    });
});

// User
Route::get('/user/dashboard', [SewaController::class, 'index'])->middleware(['auth', 'role:user'])->name('user.dashboard');
Route::get('/sewa', [SewaController::class, 'index'])->name('sewa.index');
Route::middleware('auth')->group(function () {
    Route::get('/sewa/{kendaraan}', [SewaController::class, 'show'])->name('sewa.show');
    Route::post('/sewa/{kendaraan}', [SewaController::class, 'store'])->name('sewa.store');
});
 

    
Route::get('/api/kendaraan', function () {
    return \App\Models\Kendaraan::all();
});

Route::get('/api/paket',function(){
    return \App\Models\PaketRental::all();
});

Route::get('/api/drivers', function () {
    return \App\Models\Driver::all();
});

Route::get('/api/bengkel',function(){
    return \App\Models\Bengkel::all();
});