<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; 
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\LapanganController; 
use App\Http\Controllers\PaymentController; 

Auth::routes();

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/home', function () {
    return redirect()->route('pemesanan.index');
})->middleware('auth');

Route::resource('pemesanan', PemesananController::class)->middleware('auth');
Route::get('payment/pay/{pemesanan}', [PaymentController::class, 'pay'])->name('payment.pay')->middleware('auth');
Route::post('payment/notification', [PaymentController::class, 'notificationHandler'])->name('payment.notification');


Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    Route::resource('lapangan', LapanganController::class);
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
