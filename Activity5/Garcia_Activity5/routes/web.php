<?php

// Ino-import ang Laravel Route facade para magamit ang routing functionalities.
use Illuminate\Support\Facades\Route;

// Ino-import ang CalculationController upang magamit sa route definition.
use App\Http\Controllers\CalculationController;

// Dito natin idinedefine ang route pattern na susundan ng ating URL.
// Example ng URL: http://127.0.0.1:8000/multiply/4/3/add/2/3
Route::get('{operation1}/{val1}/{val2}/{operation2}/{val3}/{val4}', 
    [CalculationController::class, 'calculate']
);
