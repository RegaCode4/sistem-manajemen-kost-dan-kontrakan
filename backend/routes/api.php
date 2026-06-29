<?php

use App\Http\Controllers\Api\BookingRequestController;
use App\Http\Controllers\Api\FacilityController;
use App\Http\Controllers\Api\RoomController;
use Illuminate\Support\Facades\Route;

/*
| Public API consumed by the React landing page. All read endpoints are public.
| Booking submission is rate-limited to deter spam.
*/

Route::middleware('throttle:60,1')->group(function () {
    Route::get('rooms/available', [RoomController::class, 'available'])->name('api.rooms.available');
    Route::get('rooms/stats', [RoomController::class, 'stats'])->name('api.rooms.stats');
    Route::get('rooms/{room}', [RoomController::class, 'show'])->name('api.rooms.show');
    Route::get('facilities', [FacilityController::class, 'index'])->name('api.facilities.index');
});

Route::post('booking-requests', [BookingRequestController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('api.booking-requests.store');
