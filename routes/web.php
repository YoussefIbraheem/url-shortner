<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::get('/{shortCode}', [\App\Http\Controllers\RedirectController::class, 'redirect'])->name('redirect');

require __DIR__.'/settings.php';
