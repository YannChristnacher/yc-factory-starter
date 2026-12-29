<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'modules/core/Pages/Welcome')->name('home');

foreach (glob(__DIR__.'/web/*.php') ?: [] as $routes) {
    require $routes;
}
