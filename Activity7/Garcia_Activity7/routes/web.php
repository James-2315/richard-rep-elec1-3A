<?php

use Illuminate\Support\Facades\Route; // Import Laravel's routing functionality
use App\Http\Controllers\Kwarta; // Import the Kwarta controller

// Define a route for the home page ("/") and return the default welcome view
Route::get('/', function () {
    return view('welcome');
});

// Define a route for "/money/{amount}" that calls the computeBreakdown() function in the Kwarta controller
Route::get('/money/{amount}', [Kwarta::class, 'computeBreakdown']);
