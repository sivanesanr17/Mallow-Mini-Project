<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\LocationController;

/*
* Public Routes
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');

Route::get('/buses/search', [BusController::class, 'search'])
    ->name('buses.search');

/*
* Authentication Routes
*/

Auth::routes();

/*
* Authenticated Routes
*/

Route::middleware('auth')->group(function () {

    // Profile (Logged-in User)
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [UserController::class, 'myProfile'])->name('show');
        Route::get('/edit', [UserController::class, 'editMyProfile'])->name('edit');
        Route::put('/', [UserController::class, 'updateMyProfile'])->name('update');
    });

    // Bus Management
    Route::middleware('can:manage buses')
        ->prefix('buses')
        ->name('buses.')
        ->group(function () {
            Route::get('/', [BusController::class, 'index'])->name('index');
            Route::get('/create', [BusController::class, 'create'])->name('create');
            Route::post('/', [BusController::class, 'store'])->name('store');
            Route::get('/{bus}/edit', [BusController::class, 'edit'])->name('edit');
            Route::put('/{bus}', [BusController::class, 'update'])->name('update');
            Route::delete('/{bus}', [BusController::class, 'destroy'])->name('destroy');
        });

    // User Management
    Route::middleware('can:manage users')
        ->prefix('users')
        ->name('users.')
        ->group(function () {

            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');

            Route::middleware('can:assign roles')->group(function () {
                Route::get('/{user}/assign-roles', [UserController::class, 'editRoles'])
                    ->name('roles.edit');

                Route::put('/{user}/assign-roles', [UserController::class, 'updateRoles'])
                    ->name('roles.update');
            });

            Route::get('/{user}', [UserController::class, 'show'])->name('show');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        });

    // Role Management
    Route::middleware('can:manage roles')
        ->prefix('roles')
        ->name('roles.')
        ->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('index');
            Route::get('/create', [RoleController::class, 'create'])->name('create');
            Route::post('/', [RoleController::class, 'store'])->name('store');
            Route::get('/{role}', [RoleController::class, 'show'])->name('show');
            Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit');
            Route::put('/{role}', [RoleController::class, 'update'])->name('update');
            Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy');
        });

    // Reports
    Route::middleware('can:view reports')
        ->prefix('reports')
        ->name('reports.')
        ->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/export/pdf', [ReportController::class, 'exportPdf'])->name('export.pdf');
        });

    // Bookings
    Route::prefix('bookings')->name('bookings.')->group(function () {

        // User bookings
        Route::get('/my', [BookingController::class, 'myBookings'])->name('my');

        Route::get('/create/{bus}', [BookingController::class, 'create'])->name('create');
        Route::post('/', [BookingController::class, 'store'])->name('store');
        Route::get('/{booking}', [BookingController::class, 'show'])->name('show');
        Route::delete('/{booking}/cancel', [BookingController::class, 'cancel'])->name('cancel');

        // Manage Bookings 
        Route::middleware('can:manage bookings')->group(function () {
            Route::get('/', [BookingController::class, 'index'])->name('index');
        });
    });
});
