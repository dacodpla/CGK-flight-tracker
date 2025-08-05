<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\FlightLogController;

Route::get('/', [FlightController::class, 'index']);
Route::get('/flights/partial', [FlightController::class, 'partial'])->name('flights.partial');
Route::get('/logbook', [FlightLogController::class, 'index'])->name('logbook.index');

// Show create form
Route::get('/logbook/create', [FlightLogController::class, 'create'])->name('logbook.create');

// Handle form submission
Route::post('/logbook', [FlightLogController::class, 'store'])->name('logbook.store');

// Show edit form
Route::get('/logbook/{id}/edit', [FlightLogController::class, 'edit'])->name('logbook.edit');

// Handle update
Route::put('/logbook/{id}', [FlightLogController::class, 'update'])->name('logbook.update');

// Delete flight
Route::delete('/logbook/{id}', [FlightLogController::class, 'destroy'])->name('logbook.destroy');

// Add Flight from Existing
Route::get('/logbook/quick-add', [FlightLogController::class, 'quickAdd'])->name('logbook.quickAdd');


