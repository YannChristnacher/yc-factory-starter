<?php

use App\Modules\_Exemple\Http\Controllers\ExampleController;
use Illuminate\Support\Facades\Route;

Route::get('/exemple', [ExampleController::class, 'index']);
