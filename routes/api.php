<?php

use App\Http\Controllers\LinkController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::prefix('/links')->group(function () {
    Route::post('/', [LinkController::class, 'createLink'])->middleware('auth:sanctum');
});

Route::get('/db/stats', [LinkController::class, 'getTableData'])->middleware('auth:sanctum');

Route::prefix('/users')->group(function () {
    Route::get('/', [UserController::class, 'getUser']);
    Route::post('/register', [UserController::class, 'register']);
    Route::post('/login', [UserController::class, 'login']);
    Route::get('/', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');
});
