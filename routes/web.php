<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin-only routes
Route::middleware(['role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/roles', [AdminController::class, 'showRoles'])->name('admin.roles');
    Route::get('/customers', [AdminController::class, 'showCustomers'])->name('admin.customers');
    Route::get('/employees/create', [AdminController::class, 'createEmployeeForm'])->name('admin.employees.create');
    Route::post('/employees', [AdminController::class, 'createEmployee'])->name('admin.employees.store');

    // Product Management (Admin Only)
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
});

// Admin and Employee routes (View only for products)
Route::middleware(['role:admin,employee'])->group(function () {
    Route::get('/products/manage', [ProductController::class, 'manage'])->name('products.manage');
    Route::get('/customers', [AdminController::class, 'showCustomers'])->name('customers.index');
});

// Customer routes (requires authentication and customer role)
Route::middleware(['role:customer'])->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/profile', [CustomerController::class, 'profile'])->name('customer.profile');
    Route::get('/purchases', [CustomerController::class, 'purchaseHistory'])->name('purchases.history');
    Route::post('/purchase/{productId}', [CustomerController::class, 'purchase'])->name('purchase.process');
});
