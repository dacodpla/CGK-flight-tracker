<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\FlightLogController;

// Redirect to login by default
Route::get('/', function () {
    return redirect()->route('login');
});

// Registration routes
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.perform');

// Login routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.perform');

// Logout route
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected area
Route::middleware('auth')->group(function () {

    // Flight board (real-time API data)
    Route::get('/flights', [FlightController::class, 'index'])->name('flights');
    Route::get('/flights/partial', [FlightController::class, 'partial'])->name('flights.partial');

    // Logbook routes (CRUD)
    Route::get('/logbook', [FlightLogController::class, 'index'])->name('logbook.index');
    Route::get('/logbook/create', [FlightLogController::class, 'create'])->name('logbook.create');
    Route::post('/logbook', [FlightLogController::class, 'store'])->name('logbook.store');
    Route::get('/logbook/{id}/edit', [FlightLogController::class, 'edit'])->name('logbook.edit');
    Route::put('/logbook/{id}', [FlightLogController::class, 'update'])->name('logbook.update');
    Route::delete('/logbook/{id}', [FlightLogController::class, 'destroy'])->name('logbook.destroy');

    // Quick add from flight data
    Route::get('/logbook/quick-add', [FlightLogController::class, 'quickAdd'])->name('logbook.quickAdd');
});
