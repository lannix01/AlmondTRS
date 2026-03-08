<?php

use App\Http\Controllers\ModuleSwitcherController;
use App\Http\Controllers\RentalsResourceController;
use App\Http\Controllers\RentalsModuleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransportModuleController;
use App\Http\Controllers\TransportResourceController;
use Illuminate\Support\Facades\Route;

$transportSections = [
    'overview',
    'vehicles',
    'routes',
    'drivers',
    'assistants',
    'assignments',
    'payments',
    'reports',
    'maintenance',
];

$rentalsSections = [
    'overview',
    'properties',
    'units',
    'occupants',
    'leases',
    'payments',
    'occupancy',
    'reports',
    'maintenance',
];

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [ModuleSwitcherController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () use ($rentalsSections, $transportSections) {
    Route::post('/switcher/{module}', [ModuleSwitcherController::class, 'enter'])
        ->whereIn('module', ['transport', 'rentals'])
        ->name('switcher.enter');

    Route::prefix('transport')
        ->middleware('module:TRANSPORT')
        ->name('transport.')
        ->group(function () use ($transportSections) {
            Route::get('/', [TransportModuleController::class, 'dashboard'])->name('dashboard');
            Route::get('/vehicles', [TransportResourceController::class, 'vehicles'])->name('vehicles.index');
            Route::post('/vehicles', [TransportResourceController::class, 'storeVehicle'])->name('vehicles.store');
            Route::get('/routes', [TransportResourceController::class, 'routesIndex'])->name('routes.index');
            Route::post('/routes', [TransportResourceController::class, 'storeRoute'])->name('routes.store');
            Route::get('/assignments', [TransportResourceController::class, 'assignments'])->name('assignments.index');
            Route::post('/assignments', [TransportResourceController::class, 'storeAssignment'])->name('assignments.store');
            Route::get('/{section}', [TransportModuleController::class, 'show'])
                ->whereIn('section', $transportSections)
                ->name('section');
        });

    Route::prefix('rentals')
        ->middleware('module:RENTALS')
        ->name('rentals.')
        ->group(function () use ($rentalsSections) {
            Route::get('/', [RentalsModuleController::class, 'dashboard'])->name('dashboard');
            Route::get('/properties', [RentalsResourceController::class, 'properties'])->name('properties.index');
            Route::post('/properties', [RentalsResourceController::class, 'storeProperty'])->name('properties.store');
            Route::get('/units', [RentalsResourceController::class, 'units'])->name('units.index');
            Route::post('/units', [RentalsResourceController::class, 'storeUnit'])->name('units.store');
            Route::get('/leases', [RentalsResourceController::class, 'leases'])->name('leases.index');
            Route::post('/leases', [RentalsResourceController::class, 'storeLease'])->name('leases.store');
            Route::get('/{section}', [RentalsModuleController::class, 'show'])
                ->whereIn('section', $rentalsSections)
                ->name('section');
        });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
