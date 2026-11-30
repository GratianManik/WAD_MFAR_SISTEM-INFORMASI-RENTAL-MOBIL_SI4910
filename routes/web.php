<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\PaketRentalController;
use App\Http\Controllers\BengkelController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');


Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::view('/driver', 'admin.placeholder', ['title' => 'Driver'])->name('driver.index');
        Route::view('/paket-rental', 'admin.placeholder', ['title' => 'Paket Rental'])->name('paket.index');
        Route::view('/settings', 'admin.placeholder', ['title' => 'Settings'])->name('settings');
        Route::view('/kontak', 'admin.placeholder', ['title' => 'Kontak'])->name('kontak');


        //Route Kendaraan
        Route::get('/kendaraan', fn () => redirect()->route('admin.kendaraan.create'))->name('kendaraan.index');
        Route::get('/kendaraan/create', [KendaraanController::class, 'create'])->name('kendaraan.create');
        Route::post('/kendaraan', [KendaraanController::class, 'store'])->name('kendaraan.store');

        Route::get('/kendaraan/{kendaraan}/edit', [KendaraanController::class, 'edit'])->name('kendaraan.edit');
        Route::put('/kendaraan/{kendaraan}', [KendaraanController::class, 'update'])->name('kendaraan.update');
        Route::delete('/kendaraan/{kendaraan}', [KendaraanController::class, 'destroy'])->name('kendaraan.destroy');


        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Hanya untuk yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', fn () => redirect()->route('paket.index'));

    // Semua role boleh melihat daftar
    Route::get('/paket', [PaketRentalController::class, 'index'])->name('paket.index');

    // Hanya admin: tambah, edit, hapus
    Route::middleware('role:admin')->group(function () {
        Route::resource('paket', PaketRentalController::class)
            ->parameters(['paket' => 'paket'])
            ->except(['index', 'show']);
    });
      Route::middleware('role:admin')->group(function () {
        Route::resource('/bengkel', BengkelController::class)
            ->except(['index', 'show']);
    });

    // ADMIN dan STAFF: boleh melihat daftar dan detail
    Route::middleware('role:admin,staff')->group(function () {
        Route::resource('/bengkel', BengkelController::class)
            ->only(['index', 'show']);
    });
});
    
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.userdashboard');})->name('user.dashboard');
});

