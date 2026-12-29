<?php

use App\Http\Controllers\LinkController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('/url', [LinkController::class, 'addUrl'])->middleware('auth:web');
Route::get('/db/stats', [LinkController::class, 'getTableData'])->middleware('auth:web');
