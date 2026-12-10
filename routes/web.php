<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FlockController;
use App\Http\Controllers\InputController;
use App\Http\Controllers\MortalityController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\RevenueController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\VaccinationController;
use App\Http\Controllers\VaccinationProgramController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read', [NotificationController::class, 'readAll'])->name('notifications.read');

    // --- Administrateur : comptes et exploitations ---
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
        Route::post('/users', [Admin\UserController::class, 'store'])->name('users.store');
        Route::get('/farms', [Admin\FarmController::class, 'index'])->name('farms.index');
        Route::post('/farms', [Admin\FarmController::class, 'store'])->name('farms.store');
    });

    // --- Responsable et agents (les Policies affinent les droits) ---
    Route::middleware('role:manager,agent')->group(function () {
        Route::get('/buildings', [BuildingController::class, 'index'])->name('buildings.index');
        Route::post('/buildings', [BuildingController::class, 'store'])->name('buildings.store');

        Route::get('/flocks', [FlockController::class, 'index'])->name('flocks.index');
        Route::get('/flocks/create', [FlockController::class, 'create'])->name('flocks.create');
        Route::post('/flocks', [FlockController::class, 'store'])->name('flocks.store');
        Route::get('/flocks/{flock}', [FlockController::class, 'show'])->name('flocks.show');
        Route::post('/flocks/{flock}/close', [FlockController::class, 'close'])->name('flocks.close');
        Route::post('/flocks/{flock}/mortalities', [MortalityController::class, 'store'])->name('mortalities.store');
        Route::post('/flocks/{flock}/productions', [ProductionController::class, 'store'])->name('productions.store');

        Route::get('/inputs', [InputController::class, 'index'])->name('inputs.index');
        Route::post('/inputs', [InputController::class, 'store'])->name('inputs.store');
        Route::get('/stock', [StockMovementController::class, 'index'])->name('stock.index');
        Route::post('/stock', [StockMovementController::class, 'store'])->name('stock.store');

        Route::get('/vaccinations', [VaccinationController::class, 'index'])->name('vaccinations.index');
        Route::post('/vaccinations/check', [VaccinationController::class, 'check'])->name('vaccinations.check');
        Route::post('/vaccinations/{vaccination}/perform', [VaccinationController::class, 'perform'])->name('vaccinations.perform');

        Route::get('/programs', [VaccinationProgramController::class, 'index'])->name('programs.index');
        Route::post('/programs', [VaccinationProgramController::class, 'store'])->name('programs.store');
        Route::get('/programs/{program}', [VaccinationProgramController::class, 'show'])->name('programs.show');
        Route::post('/programs/{program}/steps', [VaccinationProgramController::class, 'storeStep'])->name('programs.steps.store');

        Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
        Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
    });

    // --- Finances : responsable uniquement ---
    Route::middleware('role:manager')->prefix('finance')->name('finance.')->group(function () {
        Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
        Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
        Route::get('/revenues', [RevenueController::class, 'index'])->name('revenues.index');
        Route::post('/revenues', [RevenueController::class, 'store'])->name('revenues.store');
    });
});
