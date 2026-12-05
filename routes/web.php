<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Gate;

use App\Models\User;

use App\Http\Controllers\RoomController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AdminReservationController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminPaymentController;

// YETKİ KONTROLLERİ

Gate::define('admin', function (User $user) {
    return $user->isAdmin();
});

Gate::define('customer', function (User $user) {
    return $user->isCustomer();
});

// ANA SAYFA

Route::get('/', [RoomController::class, 'index'])
    ->name('home');

// GİRİŞ VE KAYIT

Route::middleware('guest')->group(function () {

    Route::get('/giris', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/giris', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    Route::get('/kayit', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/kayit', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.submit');

});

// ÇIKIŞ

Route::post('/cikis', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// YÖNETİCİ PANELİ

Route::middleware(['auth', 'can:admin'])->group(function () {

    // Dashboard

    Route::get('/yonetim', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    // Oda yönetimi

    Route::get('/yonetim/odalar', [RoomController::class, 'manage'])
        ->name('rooms.manage');

    Route::get('/odalar/ekle', [RoomController::class, 'create'])
        ->name('rooms.create');

    Route::post('/odalar', [RoomController::class, 'store'])
        ->name('rooms.store');

    Route::get('/odalar/{id}/duzenle', [RoomController::class, 'edit'])
        ->whereNumber('id')
        ->name('rooms.edit');

    Route::put('/odalar/{id}', [RoomController::class, 'update'])
        ->whereNumber('id')
        ->name('rooms.update');

    Route::delete('/odalar/{id}', [RoomController::class, 'destroy'])
        ->whereNumber('id')
        ->name('rooms.destroy');

    // Rezervasyon yönetimi

    Route::get('/yonetim/rezervasyonlar',
        [AdminReservationController::class, 'index'])
        ->name('admin.reservations.index');

    Route::patch('/yonetim/rezervasyonlar/{id}/onayla',
        [AdminReservationController::class, 'confirm'])
        ->whereNumber('id')
        ->name('admin.reservations.confirm');

    Route::patch('/yonetim/rezervasyonlar/{id}/reddet',
        [AdminReservationController::class, 'reject'])
        ->whereNumber('id')
        ->name('admin.reservations.reject');

    Route::patch('/yonetim/rezervasyonlar/{id}/tamamla',
        [AdminReservationController::class, 'complete'])
        ->whereNumber('id')
        ->name('admin.reservations.complete');

    // Rezervasyon silme

    Route::delete('/yonetim/rezervasyonlar/{id}',
        [AdminReservationController::class, 'destroy'])
        ->whereNumber('id')
        ->name('admin.reservations.destroy');

    // Müşteri yönetimi

    Route::get('/yonetim/musteriler',
        [AdminCustomerController::class, 'index'])
        ->name('admin.customers.index');

    // Gelir raporları

    Route::get('/yonetim/raporlar',
        [AdminReportController::class, 'index'])
        ->name('admin.reports.index');

    // Ödeme yönetimi

    Route::get('/yonetim/odemeler',
        [AdminPaymentController::class, 'index'])
        ->name('admin.payments.index');

});

// MÜŞTERİ PANELİ

Route::middleware(['auth', 'can:customer'])->group(function () {

    // Rezervasyon oluşturma

    Route::get('/rezervasyon/{id}',
        [ReservationController::class, 'create'])
        ->whereNumber('id')
        ->name('reservations.create');

    Route::post('/rezervasyon/{id}',
        [ReservationController::class, 'store'])
        ->whereNumber('id')
        ->name('reservations.store');

    // Rezervasyonlarım

    Route::get('/rezervasyonlarim',
        [ReservationController::class, 'index'])
        ->name('reservations.index');

    // Rezervasyon iptal etme

    Route::patch('/rezervasyonlarim/{id}/iptal',
        [ReservationController::class, 'cancel'])
        ->whereNumber('id')
        ->name('reservations.cancel');

    // Online ödeme

    Route::post('/odeme/{id}',
        [PaymentController::class, 'start'])
        ->middleware('throttle:5,1')
        ->whereNumber('id')
        ->name('payments.start');

});

// IYZICO SANDBOX CALLBACK

Route::post('/odeme/callback',
    [PaymentController::class, 'callback'])
    ->name('payments.callback');

// ODA DETAYLARI

Route::get('/odalar/{id}',
    [RoomController::class, 'show'])
    ->whereNumber('id')
    ->name('rooms.show');