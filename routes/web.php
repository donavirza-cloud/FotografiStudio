<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StudioController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [StudioController::class, 'dashboard'])->name('dashboard');
    Route::post('/bookings', [StudioController::class, 'storeBooking'])->name('bookings.store');
    Route::post('/bookings/{bookingId}/payments', [StudioController::class, 'storePayment'])->name('payments.store');
    Route::post('/bookings/{bookingId}/requests', [StudioController::class, 'requestRescheduleOrRefund'])->name('requests.store');
    Route::post('/approvals/{id}/decide', [StudioController::class, 'decideApproval'])
        ->middleware('role:admin,pemilik')
        ->name('approvals.decide');
});
