<?php

use App\Http\Controllers\AreaController;
use App\Http\Controllers\Example01Controller;
use App\Http\Controllers\MulController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;
use PhpParser\Node\Expr\AssignOp\Mul;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(Example01Controller::class)
    ->prefix('/example-01')
    ->name('example-01.')
    ->group(static function (): void {
        Route::get('', 'showForm')->name('form');
        Route::post('', 'showResult')->name('result');
    });

Route::controller(AreaController::class)
    ->prefix('/area')
    ->name('area.')
    ->group(static function (): void {
        Route::get('', 'showArea')->name('area');
        Route::post('', 'showAreaResult')->name('arearesult');
    });

Route::controller(MulController::class)
    ->prefix('/mul')
    ->name('mul.')
    ->group(static function (): void {
        Route::get('', 'showMul')->name('mul');
        Route::get('/result', 'showMulResult')->name('mulresult');
    });

Route::controller(PaymentController::class)
    ->prefix('/payment')
    ->name('payment.')
    ->group(static function (): void {
        Route::get('', 'showForm')->name('form');
        Route::post('', 'showResult')->name('result');
    });