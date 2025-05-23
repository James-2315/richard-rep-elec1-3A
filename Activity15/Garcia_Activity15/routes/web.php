<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\CatFactController;

Route::get('/weather/cities', [WeatherController::class, 'showCities'])
     ->name('weather.cities');

Route::get('/cat-fact', [CatFactController::class, 'showPage']);