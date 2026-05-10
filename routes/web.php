<?php
use App\Http\Controllers\LokasiTokoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'landingPage'])->name('landing-page');

Route::middleware('dashboardAccess')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'dashboard'])->name('dashboard');

});

Route::prefix('sales')
    ->middleware('isSales')
    ->group(function () {
        Route::get('/daftar-toko', [App\Http\Controllers\HomeController::class, 'DaftarToko'])->name('show-daftar-toko-sales');

        Route::get('/kunjungan-toko', [App\Http\Controllers\HomeController::class, 'KunjunganToko'])->name('show-kunjungan-toko-sales');
        Route::post('/kunjungan-toko/get', [LokasiTokoController::class, 'getLokasiByBarcode'])->name('get-lokasi-toko-sales');
        
    }
);

Route::prefix('admin')
    ->middleware('isAdministrator')
    ->group(function () {
        Route::get('/daftar-toko', [App\Http\Controllers\HomeController::class, 'DaftarToko'])->name('show-daftar-toko');
        Route::get('/daftar-toko/add-location', [App\Http\Controllers\HomeController::class, 'KunjunganTokoAddLocation'])->name('add-lokasi-toko');
        Route::post('/daftar-toko/add-location', [LokasiTokoController::class, 'store'])->name('post-lokasi-toko');
        Route::post('/daftar-toko/print-barcode', [LokasiTokoController::class, 'cetakBarcode'])->name('print-barcode-lokasi-toko');
        Route::patch('/daftar-toko/add-location', [LokasiTokoController::class, 'update'])->name('patch-lokasi-toko');
        Route::delete('/daftar-toko/add-location', [LokasiTokoController::class, 'destroy'])->name('delete-lokasi-toko');


    });


// Auth Routes
Auth::routes(['reset' => false]);

Route::get('/logout', function () {
    Auth::logout();
    Session::flush();
    return redirect('/');
})->name('logout');
