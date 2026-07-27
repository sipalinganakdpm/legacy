<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\WhatsappController;

/*
|--------------------------------------------------------------------------
| Guest
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/', function () {
        return redirect()->route('login');
    });

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate']);

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| User
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [UserController::class, 'dashboard'])
        ->name('user.dashboard');

    // Scan QR
    Route::get('/user/scan-qr', [DeviceController::class, 'scanQR'])
        ->name('user.scan.qr');

    // Status QR
    Route::get('/user/qr-status', [DeviceController::class, 'qrStatus'])
        ->name('user.qr.status');

    /*
    |--------------------------------------------------------------------------
    | WhatsApp Devices (User & Admin)
    |--------------------------------------------------------------------------
    */

    Route::get('/devices', [DeviceController::class, 'index'])
        ->name('devices.index');

    Route::get('/devices/create', [DeviceController::class, 'create'])
        ->name('devices.create');

    Route::post('/devices', [DeviceController::class, 'store'])
        ->name('devices.store');

    Route::delete('/devices/{device}', [DeviceController::class, 'destroy'])
        ->name('devices.destroy');

    Route::post('/devices/scan', [DeviceController::class, 'scan'])
        ->name('devices.scan');

    Route::get('/whatsapp', [WhatsappController::class, 'index'])
        ->name('whatsapp.index');

    Route::get('/whatsapp/status', [WhatsappController::class, 'status'])
        ->name('whatsapp.status');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    // User Management
    Route::get('/users', [AdminController::class, 'users'])
        ->name('admin.users');

    Route::get('/users/create', [AdminController::class, 'create'])
        ->name('admin.users.create');

    Route::post('/users/store', [AdminController::class, 'store'])
        ->name('admin.users.store');

    Route::get('/users/edit/{id}', [AdminController::class, 'edit'])
        ->name('admin.users.edit');

    Route::put('/users/update/{id}', [AdminController::class, 'update'])
        ->name('admin.users.update');

    Route::delete('/users/delete/{id}', [AdminController::class, 'destroy'])
        ->name('admin.users.delete');
});