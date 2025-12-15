<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\AppointmentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| RESTful API endpoints for the Clinic Product & Appointment Manager.
| All routes return standardized JSON responses.
|
| Authentication: Laravel Sanctum (Bearer Token)
|
*/

// Public routes (no authentication required)
Route::post('/login', [AuthController::class, 'login'])->name('api.login');

// Protected routes (requires valid Sanctum token)
Route::middleware('auth:sanctum')->group(function () {
    // Authentication
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::get('/profile', [AuthController::class, 'profile'])->name('api.profile');
    
    // Products API - Full CRUD
    Route::apiResource('products', ProductController::class)->names([
        'index' => 'api.products.index',
        'store' => 'api.products.store',
        'show' => 'api.products.show',
        'update' => 'api.products.update',
        'destroy' => 'api.products.destroy',
    ]);
    
    // Appointments API - Full CRUD
    Route::apiResource('appointments', AppointmentController::class)->names([
        'index' => 'api.appointments.index',
        'store' => 'api.appointments.store',
        'show' => 'api.appointments.show',
        'update' => 'api.appointments.update',
        'destroy' => 'api.appointments.destroy',
    ]);
});
