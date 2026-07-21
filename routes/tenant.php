<?php

use App\Http\Controllers\Tenant\Auth\TenantLoginController;
use App\Http\Controllers\Tenant\Dashboard\TenantDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['tenant.current', 'tenant.session'])->group(function (): void {
    Route::middleware('guest:tenant')->group(function (): void {
        Route::get('/login', [TenantLoginController::class, 'create'])->name('tenant.login');
        Route::post('/login', [TenantLoginController::class, 'store'])
            ->middleware('throttle:tenant-login')
            ->name('tenant.login.store');
    });

    Route::middleware('auth:tenant')->group(function (): void {
        Route::get('/dashboard', TenantDashboardController::class)->name('tenant.dashboard');
        Route::post('/logout', [TenantLoginController::class, 'destroy'])->name('tenant.logout');
    });
});
