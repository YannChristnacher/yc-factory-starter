<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

foreach (glob(__DIR__.'/web/*.php') ?: [] as $routes) {
    require $routes;
}
