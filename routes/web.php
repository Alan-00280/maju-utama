<?php
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'landingPage'])->name('landing-page');

Route::middleware('isAnyAdmin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'dashboard'])->name('dashboard');
});

Route::middleware('isVendorAdmin')->group(function () {
    
});

Route::middleware('isAdministrator')->group(function () {
    
});

// Auth Routes
Auth::routes(['reset' => false]);

Route::get('/logout', function () {
    Auth::logout();
    Session::flush();
    return redirect('/');
})->name('logout');
