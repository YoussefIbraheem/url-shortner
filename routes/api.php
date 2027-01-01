<?php

use App\Http\Controllers\LinkController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::middleware('auth:sanctum')->prefix('/links')->group(function () {
    Route::post('/', [LinkController::class, 'createLink']);
    Route::patch('/{id}', [LinkController::class, 'updateLink']);
    Route::get('/', [LinkController::class, 'listLinks']);
    Route::get('/{id}', [LinkController::class, 'getLinkById']);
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
