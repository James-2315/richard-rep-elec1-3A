<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\CatFactController;

Route::get('/weather', [WeatherController::class, 'getWeather']);   
Route::get('/cat-fact', [CatFactController::class, 'random']);    
