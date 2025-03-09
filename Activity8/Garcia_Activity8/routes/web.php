<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});

// Defines a route for customer information.
// This route accepts optional parameters: order number, name, and address.
// It calls the 'customer' method in OrderController.
// The route name is 'customer'.
Route::get('/customer/{order_no?}/{name?}/{address?}', [OrderController::class, 'customer'])->name('customer');

// Defines a route for item details.
// It accepts optional parameters: item number, name, and price.
// Calls the 'item' method in OrderController.
// The route name is 'item'.
Route::get('/item/{item_no?}/{name?}/{price?}', [OrderController::class, 'item'])->name('item');

// Defines a route for order information.
// It accepts optional parameters: customer ID, name, order number, and date.
// Calls the 'order' method in OrderController.
// The route name is 'order'.
Route::get('/order/{customer_id?}/{name?}/{order_no?}/{date?}', [OrderController::class, 'order'])->name('order');

// Defines a route for order details.
// It accepts optional parameters: transaction number, order number, item ID, name, price, and quantity.
// Calls the 'orderDetails' method in OrderController.
// The route name is 'orderdetails'.
Route::get('/orderdetails/{trans_no?}/{order_no?}/{item_id?}/{name?}/{price?}/{qty?}', [OrderController::class, 'orderDetails'])->name('orderdetails');

