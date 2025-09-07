<?php
// Add these to routes/api.php

use App\Http\Controllers\API\EmployeeController as ApiEmployeeController;
use App\Http\Controllers\API\AuthController;


Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('employees', ApiEmployeeController::class);
});
