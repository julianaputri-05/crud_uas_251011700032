<?php

use App\Http\Controllers\Api\ContactApiController;
use App\Http\Controllers\Api\MenuApiController;
use App\Http\Controllers\Api\UserApiController;
use Illuminate\Support\Facades\Route;

// REST API CRUD (JSON)
Route::apiResource('menu', MenuApiController::class);
Route::apiResource('contacts', ContactApiController::class);
Route::apiResource('users', UserApiController::class);