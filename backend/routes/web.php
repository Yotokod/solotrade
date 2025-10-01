<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// All routes handled by Vue Router (SPA)
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
