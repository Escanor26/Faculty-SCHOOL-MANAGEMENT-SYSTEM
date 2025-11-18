<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FacultyApiController;
use App\Http\Controllers\Api\AuthController;



Route::middleware('auth:sanctum')->prefix('faculties')->group(function () {
    Route::get('/', [FacultyApiController::class, 'index']);
    Route::post('/', [FacultyApiController::class, 'store']);
    Route::get('/{user}', [FacultyApiController::class, 'show']);
    Route::put('/{user}', [FacultyApiController::class, 'update']);
    Route::delete('/{user}', [FacultyApiController::class, 'destroy']);
    Route::post('/{user}/archive', [FacultyApiController::class, 'archive']); 
    Route::post('/{user}/restore', [FacultyApiController::class, 'restore']);

});

    Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');