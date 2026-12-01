<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BengkelController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\PaketRentalController;
use App\Http\Controllers\DriverController;
use Illuminate\Support\Facades\Route;



Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

      
        Route::view('/driver', 'admin.placeholder', ['title' => 'Driver'])->name('driver.index');
        Route::view('/paket-rental', 'admin.placeholder', ['title' => 'Paket Rental'])->name('paket.index');
        Route::view('/settings', 'admin.placeholder', ['title' => 'Settings'])->name('settings');
        Route::view('/kontak', 'admin.placeholder', ['title' => 'Kontak'])->name('kontak');

        
        Route::redirect('/kendaraan', '/admin/kendaraan/create')->name('kendaraan.index');
        Route::resource('kendaraan', KendaraanController::class)->except(['index', 'show']);
    });

// auth tapi harus admin
Route::middleware('auth')->group(function () {

    
    Route::get('/paket', [PaketRentalController::class, 'index'])->name('paket.index');

    Route::middleware('role:admin')->group(function () {
        Route::resource('paket', PaketRentalController::class)->parameters(['paket' => 'paket'])->except(['index', 'show']);

        Route::resource('bengkel', BengkelController::class)->except(['index', 'show']);
    });

    
    Route::middleware('role:admin,staff')->group(function () {
        Route::resource('bengkel', BengkelController::class)->only(['index', 'show']);
    });
      
    Route::resource('drivers', DriverController::class)->middleware('role:admin');
});



// ini buat user nanti
Route::view('/user/dashboard', 'user.userdashboard')->middleware(['auth', 'role:user'])->name('user.dashboard');