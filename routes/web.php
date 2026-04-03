<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminGuestManagementController;
use App\Http\Controllers\RsvpController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RsvpController::class, 'login'])->name('rsvp.login');
Route::post('/login/phone', [RsvpController::class, 'loginViaPhone'])->name('rsvp.login.phone');

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.store');

Route::middleware('auth:web')->group(function (): void {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/guests', [AdminGuestManagementController::class, 'index'])->name('admin.guests.index');
    Route::post('/admin/families', [AdminGuestManagementController::class, 'storeFamily'])->name('admin.families.store');
    Route::put('/admin/families/{family}', [AdminGuestManagementController::class, 'updateFamily'])->name('admin.families.update');
    Route::delete('/admin/families/{family}', [AdminGuestManagementController::class, 'destroyFamily'])->name('admin.families.destroy');
    Route::post('/admin/families/{family}/guests', [AdminGuestManagementController::class, 'storeGuest'])->name('admin.families.guests.store');
    Route::put('/admin/guests/{guest}', [AdminGuestManagementController::class, 'updateGuest'])->name('admin.guests.update');
    Route::delete('/admin/guests/{guest}', [AdminGuestManagementController::class, 'destroyGuest'])->name('admin.guests.destroy');
    Route::post('/admin/guests/{guest}/token', [AdminGuestManagementController::class, 'generateToken'])->name('admin.guests.token');
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});

Route::get('/rsvp/{token}', [RsvpController::class, 'authenticateViaToken'])
    ->whereAlphaNumeric('token')
    ->name('rsvp.token');

Route::middleware('auth:guest')->group(function (): void {
    Route::get('/rsvp', [RsvpController::class, 'index'])->name('rsvp.index');
    Route::post('/rsvp', [RsvpController::class, 'update'])->name('rsvp.update');
});
