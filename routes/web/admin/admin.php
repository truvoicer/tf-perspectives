<?php

use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', SubstituteBindings::class])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        require __DIR__.'/perspectives.php';
    });
});
