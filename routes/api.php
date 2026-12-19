<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\EventController;

use App\Models\User;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;


Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);
    //Les rutes que es troben dins d'aquest grup de middleware només seran accessibles per a usuaris autenticats amb 'auth:sanctum'
    // RUTES 'user'
    // Cerca per 'binding ajustat'
    Route::bind('user', function ($value) {
        return is_numeric($value)
            ? User::findOrFail($value) // Cerca per 'id'
            : User::where('email', $value)->firstOrFail(); // Cerca per 'email'
    });
    Route::apiResource('user', UserController::class)->middleware('CheckRoleAdmin')->except('show'); // contempla tots els mètodes a l'hora, excepte 'show'
    Route::get('/user/{user}', [UserController::class, 'show']); // Mostra un usuari específic

    //RUTES 'event'
    Route::get('/event/{value}', [EventController::class, 'show']); // Cerca per id de event o per 'homeTeam' o 'awayTeam' name
    Route::get('/event', [EventController::class, 'index']); // Mostra tots els posts
    Route::post('/event', [EventController::class, 'store']); // Crea events
});