<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthenticatedSessionController::class, 'login']);
Route::get('/menu/{tableId}', [ProductController::class, 'publicMenu']);
Route::get('/tables/{tableNumber}/qrcode', [TableController::class, 'generateQrCode']);
Route::get('/health', fn() => response()->json(['status' => 'healthy']));

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    // Authentication
    Route::post('/logout', [AuthenticatedSessionController::class, 'logout']);
    Route::get('/user', [AuthenticatedSessionController::class, 'user']);
    
    // Dashboard & Analytics
Route::prefix('dashboard')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/stats', [DashboardController::class, 'getStats']);
    Route::get('/sales', [DashboardController::class, 'getDailySales']);
    Route::get('/stats/categories', [DashboardController::class, 'getCategorySales']);
    Route::get('/stats/top-products', [DashboardController::class, 'getTopProducts']);
});
    // Orders Management
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index']);
        Route::post('/', [OrderController::class, 'store']);
        Route::get('/{order}', [OrderController::class, 'show']);
        Route::post('/{order}/status', [OrderController::class, 'updateStatus'])
            ->middleware('role:admin,waiter,kitchen');
        Route::post('/{order}/payment', [OrderController::class, 'updatePaymentStatus'])
            ->middleware('role:admin,cashier');
        Route::get('/{order}/invoice', [OrderController::class, 'generateInvoice'])
            ->middleware('role:admin,cashier');
        Route::delete('/{order}', [OrderController::class, 'destroy'])
            ->middleware('role:admin');
        Route::get('/orders/cashier', [OrderController::class, 'getCashierOrders'])
            ->middleware('role:admin,cashier');

        
        // Kitchen & Delivery Routes
        Route::get('/kitchen/pending', [OrderController::class, 'getKitchenOrders'])
            ->middleware('role:admin,kitchen');
        Route::get('/delivery/pending', [OrderController::class, 'getDeliveryOrders'])
            ->middleware('role:admin,delivery');
    });

    // Products Management
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::post('/products', [ProductController::class, 'store'])->middleware('role:admin');
    Route::put('/products/{product}', [ProductController::class, 'update'])->middleware('role:admin');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->middleware('role:admin');
    Route::patch('/products/{product}/stock', [ProductController::class, 'updateStock'])->middleware('role:admin');
    Route::patch('/products/{product}/toggle-availability', [ProductController::class, 'toggleAvailability'])->middleware('role:admin');

    // Categories Management
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    Route::post('/categories', [CategoryController::class, 'store'])->middleware('role:admin');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->middleware('role:admin');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->middleware('role:admin');

    // Users Management
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [AgentController::class, 'index']);
        Route::post('/users', [AgentController::class, 'store']);
        Route::put('/users/{user}', [AgentController::class, 'update']);
        Route::delete('/users/{user}', [AgentController::class, 'destroy']);
    });

    // Tables Management
    Route::apiResource('tables', TableController::class);

    // Agent Management
    Route::prefix('agents')->group(function () {
        Route::post('/check-in', [AgentController::class, 'checkIn']);
        Route::post('/check-out', [AgentController::class, 'checkOut']);
        Route::get('/active', [AgentController::class, 'getActiveAgents']);
    });

    // Dashboard & Analytics
    Route::prefix('dashboard')->middleware('role:admin')->group(function () {
        Route::get('/stats', [DashboardController::class, 'getStats']);
        Route::get('/sales', [DashboardController::class, 'getDailySales']);
        Route::get('/stats/categories', [DashboardController::class, 'getCategorySales']);
        Route::get('/stats/top-products', [DashboardController::class, 'getTopProducts']);
    });
});