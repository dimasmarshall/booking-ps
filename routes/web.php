<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PembeliController;

use App\Http\Controllers\RentalController;
use App\Http\Controllers\PlaystationController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get(
            '/dashboard',
            [AdminController::class, 'dashboard']
        );

        Route::resource(
            'payments',
            PaymentController::class
        );
});

Route::middleware(['auth','role:owner'])
    ->prefix('owner')
    ->group(function () {

        Route::get(
            '/dashboard',
            [OwnerController::class, 'dashboard']
        );

        Route::resource(
            'rentals',
            RentalController::class
        );

        Route::resource(
            'playstations',
            PlaystationController::class
        );
});

Route::middleware(['auth','role:pembeli'])
    ->prefix('pembeli')
    ->group(function () {

        Route::get(
            '/dashboard',
            [PembeliController::class, 'dashboard']
        );

        Route::resource(
            'bookings',
            BookingController::class
        );
});

Route::middleware('auth')->group(function () {

    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');
});

require __DIR__.'/auth.php';