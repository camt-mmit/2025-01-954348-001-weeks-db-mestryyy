<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::controller(ProfileController::class)
    ->prefix('/profile')
    ->name('profile.')
    ->group(static function() {
        Route::get('','show')->name('show');
    });