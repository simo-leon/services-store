<?php

use Illuminate\Support\Facades\Route;
use Simo\Services\Http\Controllers\Admin\ReservationController;
use Simo\Services\Http\Controllers\Admin\ServiceController;

Route::group(['prefix' => 'simo-services'], function () {
    Route::get('reservations', [ReservationController::class, 'index'])->name('admin.simo.services.reservations.index');
    Route::get('reservations/{id}', [ReservationController::class, 'show'])->name('admin.simo.services.reservations.show');
    Route::put('reservations/{id}', [ReservationController::class, 'update'])->name('admin.simo.services.reservations.update');

    Route::get('services', [ServiceController::class, 'index'])->name('admin.simo.services.services.index');
    Route::get('services/{id}/edit', [ServiceController::class, 'edit'])->name('admin.simo.services.services.edit');
    Route::put('services/{id}', [ServiceController::class, 'update'])->name('admin.simo.services.services.update');
});
