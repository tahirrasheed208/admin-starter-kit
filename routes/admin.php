<?php

use Illuminate\Support\Facades\Route;

Route::name('admin.')->prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', function () {
        return 'dashboard';
    });
});
