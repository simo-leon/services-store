<?php

use Illuminate\Support\Facades\Route;
use Simo\Services\Http\Controllers\Admin\InquiryController;
use Simo\Services\Http\Controllers\Admin\ReservationController;
use Simo\Services\Http\Controllers\Admin\ServiceController;

Route::group(['prefix' => 'simo-services'], function () {
    Route::get('reservations', [ReservationController::class, 'index'])->name('admin.simo.services.reservations.index');
    Route::get('reservations/calendar', [ReservationController::class, 'calendar'])->name('admin.simo.services.reservations.calendar');
    Route::get('reservations/statistics', [ReservationController::class, 'statistics'])->name('admin.simo.services.reservations.statistics');
    Route::get('reservations/{id}', [ReservationController::class, 'show'])->name('admin.simo.services.reservations.show');
    Route::put('reservations/{id}', [ReservationController::class, 'update'])->name('admin.simo.services.reservations.update');
    Route::get('reservations/files/{file}', [ReservationController::class, 'file'])->name('admin.simo.services.reservations.file');

    Route::get('inquiries', [InquiryController::class, 'index'])->name('admin.simo.services.inquiries.index');
    Route::get('inquiries/{id}', [InquiryController::class, 'show'])->name('admin.simo.services.inquiries.show');
    Route::put('inquiries/{id}', [InquiryController::class, 'update'])->name('admin.simo.services.inquiries.update');

    Route::get('services', [ServiceController::class, 'index'])->name('admin.simo.services.services.index');
    Route::get('services/{id}/edit', [ServiceController::class, 'edit'])->name('admin.simo.services.services.edit');
    Route::put('services/{id}', [ServiceController::class, 'update'])->name('admin.simo.services.services.update');
});
