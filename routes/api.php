<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('user', function (Request $request) {
    return auth()->user();
})->middleware('auth:sanctum');



Route::get('plays', [\App\Http\Controllers\Api\PlaysController::class, 'index']);
Route::post('plays', [\App\Http\Controllers\Api\PlaysController::class, 'store'])->middleware('auth:sanctum');
Route::get('plays/{play}', [\App\Http\Controllers\Api\PlaysController::class, 'show']);
Route::patch('plays/{play}', [\App\Http\Controllers\Api\PlaysController::class, 'update'])->middleware('auth:sanctum');
Route::delete('plays/{play}', [\App\Http\Controllers\Api\PlaysController::class, 'destroy'])->middleware('auth:sanctum');

Route::get('plays/{play}/acts', [\App\Http\Controllers\Api\ActsController::class, 'index']);
Route::post('plays/{play}/acts', [\App\Http\Controllers\Api\ActsController::class, 'store'])->middleware('auth:sanctum');
Route::get('plays/{play}/acts/{act}', [\App\Http\Controllers\Api\ActsController::class, 'show']);
Route::patch('plays/{play}/acts/{act}', [\App\Http\Controllers\Api\ActsController::class, 'update'])->middleware('auth:sanctum');
Route::delete('plays/{play}/acts/{act}', [\App\Http\Controllers\Api\ActsController::class, 'destroy'])->middleware('auth:sanctum');

Route::get('plays/{play}/acts/{act}/dialogues', [\App\Http\Controllers\Api\DialoguesController::class, 'index']);
Route::post('plays/{play}/acts/{act}/dialogues', [\App\Http\Controllers\Api\DialoguesController::class, 'store'])->middleware('auth:sanctum');
Route::patch('plays/{play}/acts/{act}/dialogues/{dialogue}', [\App\Http\Controllers\Api\DialoguesController::class, 'update'])->middleware('auth:sanctum');
Route::delete('plays/{play}/acts/{act}/dialogues/{dialogue}', [\App\Http\Controllers\Api\DialoguesController::class, 'destroy'])->middleware('auth:sanctum');

Route::get('tags', [\App\Http\Controllers\Api\TagsController::class, 'index']);
Route::post('tags', [\App\Http\Controllers\Api\TagsController::class, 'store'])->middleware('auth:sanctum');
Route::patch('tags/{tag}', [\App\Http\Controllers\Api\TagsController::class, 'update'])->middleware('auth:sanctum');
Route::delete('tags/{tag}', [\App\Http\Controllers\Api\TagsController::class, 'destroy'])->middleware('auth:sanctum');