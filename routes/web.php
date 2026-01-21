<?php

use Illuminate\Support\Facades\Route;

Route::post('sign-up', [\App\Http\Controllers\AuthController::class, 'register']);
Route::post('sign-in', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::post('sign-out',[\App\Http\Controllers\AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::get('/', function () {
    return view('welcome');
});
