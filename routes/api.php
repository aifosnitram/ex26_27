<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\IncidentController;
use App\Models\User;

Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

//Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);

    // Rutes per a la gestió de categories
    Route::get('category/find/{value}', [CategoryController::class, 'find']);
    Route::apiResource('category', CategoryController::class)->except('update', 'destroy'); 

    // Rutes per a la gestió d'incidents
    Route::apiResource('incident', IncidentController::class);
    //Route::apiResource(('user'), UserController::class);
    // Rutes per a la gestió d'usuaris
    Route::bind('user', function ($value) {
        return is_numeric($value)
        ? User::findOrFail($value) // Cerca per 'id'
        : User::where('email', $value)->firstOrFail(); // Cerca per 'email'
    });
    Route::apiResource('user', UserController::class)->only('show');
    
    // RUTES PROTEGIDES NOMÉS PER 'ADMIN'
    Route::middleware('CHECK-ROLEADMIN')->group(function () {
        Route::apiResource('user', UserController::class)->except('show');
    });
//});
