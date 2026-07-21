<?php

use App\Http\Controllers\Marketing\ContactMessageController;
use App\Models\Tenant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Tenant::current()) {
        return Auth::guard('tenant')->check()
            ? redirect()->route('tenant.dashboard')
            : redirect()->route('tenant.login');
    }

    return view('home');
})->name('home');

Route::post('/contact', [ContactMessageController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

require __DIR__.'/tenant.php';
