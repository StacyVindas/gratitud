<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SubscriptionController;

Route::prefix('')
    ->controller(HomeController::class)
    ->group(function () {
        Route::match(['GET', 'POST'], '/{accion?}/{id?}', 'resolver')->name('home');
    });

Route::prefix('carrito')
    ->controller(CartController::class)
    ->group(function () {
        Route::post('/agregar', 'agregar')->name('carrito_agregar');
    });

Route::prefix('suscripcion')
    ->controller(SubscriptionController::class)
    ->group(function () {
        Route::post('/guardar', 'guardar')->name('suscripcion_guardar');
    });