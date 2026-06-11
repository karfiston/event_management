<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;

Route::middleware(['auth.redirect', 'no-back'])->group(function () {

    Route::get('/dashboard', [DashboardController::class,'index']);

    Route::resource('events', EventController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('bookings', BookingController::class);

    Route::get('/report', [BookingController::class,'report']);

});

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard',
        [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('events', EventController::class);

    Route::resource('clients', ClientController::class);

    Route::resource('bookings', BookingController::class);

    Route::get('/report',
        [BookingController::class, 'report'])
        ->name('report');

    Route::get('/profile',
        [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile',
        [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile',
        [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';