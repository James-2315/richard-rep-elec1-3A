<?php

use App\Http\Controllers\Admin\CustomerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\UserController;
use App\Http\Middleware\AuthenticateUser;

// Authentication Routes
Route::post('/register', [AuthController::class, 'register'])->name('register'); // Register a new user
Route::post('/login', [AuthController::class, 'login'])->name('login'); // User login
Route::post('/admin/login', [AuthController::class, 'adminLogin']); // Admin login

// Views Routes
Route::get('/login', fn() => view('auth.login'))->name('login'); // Login page view
Route::get('/admin/login', fn() => view('auth.admin-login'))->name('admin.login'); // Admin login page view
Route::get('/register', fn() => view('auth.register')); // Register page view
Route::get('/', fn() => view('welcome')); // Home page view

// Public Routes
Route::get('/categories', [CategoryController::class, 'index']); // Display categories
Route::get('/products', [ProductController::class, 'index']); // Display products

// User Routes with Authentication
Route::middleware([AuthenticateUser::class])->group(function () {

    // User Home Page
    Route::get('/user/homepage', [UserController::class, 'home'])->name('user.homepage');

    // User Dashboard and Products
    Route::get('/user/products', [UserController::class, 'index'])->name('user.products.index'); // View all products
    Route::get('/user/profile', [UserController::class, 'showProfile'])->name('user.profile'); // View user profile
    Route::post('/user/profile/update', [UserController::class, 'updateProfile'])->name('user.profile.update'); // Update user profile

    // Product Routes
    Route::get('/product/{id}', [UserController::class, 'showProduct'])->name('user.product.show'); // View individual product
    Route::post('/buy-now', [UserController::class, 'buyNow'])->name('user.buy.now'); // Add product to cart for buying

    // Cart Routes
    Route::post('cart/add/{id}', [UserController::class, 'addToCart'])->name('user.cart.add'); // Add product to cart
    Route::get('/cart', [UserController::class, 'viewCart'])->name('user.cart.view'); // View cart
    Route::get('/orders/track', [UserController::class, 'trackOrder'])->name('user.orders.track'); // Track orders
    Route::put('/cart/{id}', [UserController::class, 'updateCartQuantity'])->name('user.cart.update'); // Update cart quantity
    Route::delete('/cart/remove/{id}', [UserController::class, 'removeFromCart'])->name('user.cart.remove'); // Remove product from cart

    // Orders Route
    Route::get('/my-orders', [UserController::class, 'myOrders'])->name('user.orders'); // View user’s orders

    // Checkout Route
    Route::post('/checkout', [UserController::class, 'checkout'])->name('user.checkout'); // Proceed to checkout

    // Review Routes
    Route::post('/review/add', [UserController::class, 'addReview'])->name('user.review.add'); // Add product review
    Route::delete('/review/delete/{id}', [UserController::class, 'deleteReview'])->name('user.review.delete'); // Delete product review

    // Logout Route
    Route::post('/logout', [AuthController::class, 'userLogout'])->name('user.logout'); // User logout
});

// Admin Routes (Authentication Required)
Route::middleware('auth:admin')->group(function () {
    
    // Admin Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard'); // Admin dashboard view

    // Category Management Routes
    Route::get('/admin/categories', [CategoryController::class, 'index'])->name('admin.categories.index'); // View all categories
    Route::post('/categories/store', [CategoryController::class, 'store']); // Add new category
    Route::put('/categories/{id}', [CategoryController::class, 'update']); // Update existing category
    Route::get('/admin/categories/edit/{id}', [CategoryController::class, 'edit'])->name('admin.categories.edit'); // Edit category
    Route::put('/admin/categories/update/{id}', [CategoryController::class, 'update'])->name('admin.categories.update'); // Update category
    Route::delete('/admin/categories/delete/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy'); // Delete category

    // Product Management Routes
    Route::get('/admin/products', [ProductController::class, 'index'])->name('admin.products.index'); // View all products
    Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store'); // Add new product
    Route::get('/admin/products/create', [ProductController::class, 'create'])->name('admin.products.create'); // Create product page
    Route::get('/products/edit/{id}', [ProductController::class, 'edit'])->name('admin.products.edit'); // Edit product
    Route::post('/products/update/{id}', [ProductController::class, 'update'])->name('admin.products.update'); // Update product details
    Route::delete('/admin/products/{id}', [ProductController::class, 'destroy'])->name('admin.products.destroy'); // Delete product

    // Order Management Routes
    Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders.index'); // View all orders
    Route::post('/orders/store', [OrderController::class, 'store']); // Store new order
    Route::put('/admin/orders/update-status/{id}', [OrderController::class, 'updateStatus'])->name('admin.orders.updateStatus'); // Update order status
    Route::delete('/admin/orders/delete/{id}', [OrderController::class, 'destroy'])->name('admin.orders.destroy'); // Delete order

    // Customer Management Routes
    Route::get('/admin/users', [CustomerController::class, 'customers'])->name('admin.users.index'); // View all customers
    Route::get('/admin/users/edit/{id}', [CustomerController::class, 'editCustomer'])->name('admin.users.customers.edit'); // Edit customer details
    Route::put('/admin/users/update/{id}', [CustomerController::class, 'updateCustomer'])->name('admin.users.customers.update'); // Update customer details
    Route::delete('/admin/users/delete/{id}', [CustomerController::class, 'deleteCustomer'])->name('admin.users.customers.delete'); // Delete customer

    // Review Management Routes
    Route::get('/admin/reviews', [ReviewController::class, 'index'])->name('admin.reviews.index'); // View all reviews
    Route::put('/admin/reviews/update/{id}', [ReviewController::class, 'updateReview'])->name('admin.reviews.update'); // Update review
    Route::delete('/admin/reviews/delete/{id}', [ReviewController::class, 'deleteReviews'])->name('admin.reviews.destroy'); // Delete review

    // Admin Logout Route
    Route::post('/admin/logout', [AuthController::class, 'adminLogout'])->name('admin.logout'); // Admin logout
});
