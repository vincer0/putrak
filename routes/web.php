<?php

declare(strict_types=1);

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerLocationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\TruckController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Welcome'))->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('trucks', TruckController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('customer-locations', CustomerLocationController::class);
    Route::resource('drivers', DriverController::class);
    Route::resource('jobs', JobController::class);
    Route::resource('customer-locations', CustomerLocationController::class);

    // API endpoint for getting customer locations via AJAX
    Route::get('api/customers/{customer}/locations', [CustomerLocationController::class, 'getCustomerLocations'])
        ->name('api.customer.locations');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
