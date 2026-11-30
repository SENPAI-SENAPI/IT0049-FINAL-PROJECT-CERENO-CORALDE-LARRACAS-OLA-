<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SaleController;

Route::get('/', function () {
    return redirect('/products');
});

// Products
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/create', [ProductController::class, 'create']);
Route::post('/products/create', [ProductController::class, 'store']);

Route::get('/products/edit/{id}', [ProductController::class, 'edit']);
Route::post('/products/edit/{id}', [ProductController::class, 'update']);

Route::delete('/products/delete/{id}', [ProductController::class, 'destroy']);

// Customer Management
Route::get('/customers', [CustomerController::class, 'index']);

Route::get('/customers/create', [CustomerController::class, 'create']);
Route::post('/customers/create', [CustomerController::class, 'store']);

Route::get('/customers/edit/{id}', [CustomerController::class, 'edit']);
Route::post('/customers/edit/{id}', [CustomerController::class, 'update']);

Route::delete('/customers/delete/{id}', [CustomerController::class, 'destroy']);

// User Management
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/create', [UserController::class, 'create']);
Route::post('/users/create', [UserController::class, 'store']);
Route::get('/users/edit/{id}', [UserController::class, 'edit']);
Route::post('/users/edit/{id}', [UserController::class, 'update']);
Route::delete('/users/delete/{id}', [UserController::class, 'destroy']);

// Sales Management
Route::get('/sales', [SaleController::class, 'index']);
Route::get('/sales/create', [SaleController::class, 'create']);
Route::post('/sales/create', [SaleController::class, 'store']);
Route::delete('/sales/{id}', [SaleController::class, 'destroy']);