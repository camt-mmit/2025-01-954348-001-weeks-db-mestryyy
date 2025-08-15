<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(MainController::class)
    ->group(static function() {
        Route::get('/home','showHome')->name('home');
        Route::get('/friends','showFriends')->name('friends');
        Route::get('/schedule','showSchedule')->name('schedule');
        Route::get('/about-me','showAboutme')->name('about-me');
    });