
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookingApiController;
use App\Http\Controllers\Api\AuthApiController;

// API Login - Generate Bearer Token
Route::post('/login', [AuthApiController::class, 'login'])
    ->middleware('throttle:5,1');

// Protected API Routes
Route::middleware('auth:sanctum')->group(function () {

    // Get authenticated user
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // API Logout
    Route::post('/logout', [AuthApiController::class, 'logout']);

    // REST API Booking
    Route::apiResource('bookings', BookingApiController::class);
});
