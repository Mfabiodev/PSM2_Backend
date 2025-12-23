<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Enjoy building your API!
|
*/

// Auth routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::post('/refresh', [AuthController::class, 'refresh']);

// Protected routes - need authentication
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/user/update-profile', [AuthController::class, 'updateProfile']);
});

// Other API routes
Route::apiResource('rooms', \App\Http\Controllers\Api\RoomController::class);
Route::apiResource('conference-rooms', \App\Http\Controllers\Api\ConferenceRoomController::class);
Route::apiResource('clients', \App\Http\Controllers\Api\ClientController::class);
Route::apiResource('leads', \App\Http\Controllers\Api\LeadController::class);
Route::apiResource('reservations', \App\Http\Controllers\Api\ReservationController::class);
Route::apiResource('payments', \App\Http\Controllers\Api\PaymentController::class);
Route::apiResource('services', \App\Http\Controllers\Api\ServiceItemController::class);
Route::apiResource('audits', \App\Http\Controllers\Api\AuditController::class);