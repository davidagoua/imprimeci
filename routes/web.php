<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

// Authentication Routes
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard - Accessible to all authenticated users
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Clients
    // Write: Admin, Commercial
    Route::match(['get', 'post'], 'clients/create', [ClientController::class, 'create'])->name('clients.create')
        ->middleware('role:admin,commercial');
    Route::post('clients', [ClientController::class, 'store'])->name('clients.store')
        ->middleware('role:admin,commercial');
    
    // Read: Admin, Commercial, Caissier
    Route::get('clients', [ClientController::class, 'index'])->name('clients.index')
        ->middleware('role:admin,commercial,caissier');
        
    // Specific client actions must be before {client} if they match the pattern (edit is fine, create is not)
    Route::get('clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit')
        ->middleware('role:admin,commercial');
    Route::put('clients/{client}', [ClientController::class, 'update'])->name('clients.update')
        ->middleware('role:admin,commercial');
    Route::delete('clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy')
        ->middleware('role:admin,commercial');

    // Show must be last to avoid catching "create"
    Route::get('clients/{client}', [ClientController::class, 'show'])->name('clients.show')
        ->middleware('role:admin,commercial,caissier');

    // Products
    // Write: Admin, Commercial
    Route::get('products/create', [ProductController::class, 'create'])->name('products.create')
        ->middleware('role:admin,commercial');
    Route::post('products', [ProductController::class, 'store'])->name('products.store')
        ->middleware('role:admin,commercial');
        
    // Read: All roles
    Route::get('products', [ProductController::class, 'index'])->name('products.index');
    
    Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit')
        ->middleware('role:admin,commercial');
    Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update')
        ->middleware('role:admin,commercial');
    Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy')
        ->middleware('role:admin,commercial');

    Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');

    // Orders
    // Read: All roles
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');

    // Write (Create): Admin, Commercial - MUST BE BEFORE {order}
    Route::get('orders/create', [OrderController::class, 'create'])->name('orders.create')
        ->middleware('role:admin,commercial');
    Route::post('orders', [OrderController::class, 'store'])->name('orders.store')
        ->middleware('role:admin,commercial');

    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    
    // Write (Update): All roles (for status updates)
    Route::get('orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::put('orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::put('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status.update');
    Route::put('order-items/{item}/status', [OrderController::class, 'updateItemStatus'])->name('order-items.status.update');
    
    // Write (Delete): Admin, Commercial
    Route::delete('orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy')
        ->middleware('role:admin,commercial');


    // Payments
    // Write: Admin, Caissier
    Route::post('orders/{order}/payments', [App\Http\Controllers\PaymentController::class, 'store'])
        ->name('orders.payments.store')
        ->middleware('role:admin,caissier');
        
    // Read (Receipts): Admin, Caissier, Commercial
    Route::get('payments/{payment}/receipt', [App\Http\Controllers\PaymentController::class, 'downloadReceipt'])
        ->name('payments.receipt')
        ->middleware('role:admin,caissier,commercial');

    // Users (Admin only)
    Route::resource('users', UserController::class)->middleware('role:admin');
});
