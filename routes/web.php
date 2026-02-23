<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\CashierController;
use App\Http\Controllers\Admin\SalesReportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\POS\POSController;
use App\Http\Controllers\POS\CheckoutController;

// Public routes
Route::get('/', function () {
    return redirect('/login');
});

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware(['auth'])->group(function () {
    
    // Admin routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Product management
        Route::resource('products', ProductController::class);
        
        // Category management
        Route::resource('categories', CategoryController::class);
        
        // Stock management
        Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
        Route::post('/stock/add', [StockController::class, 'add'])->name('stock.add');
        
        // Cashier management
        Route::resource('cashiers', CashierController::class);
        
        // Sales reports
        Route::get('/reports/sales', [SalesReportController::class, 'index'])->name('reports.sales');
        Route::get('/reports/today', [SalesReportController::class, 'todaySales'])->name('reports.today');
        Route::get('/reports/sales/{sale}', [SalesReportController::class, 'show'])->name('reports.show');
        
        // Settings
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });
    
    // POS routes (accessible by both admin and cashier)
    Route::prefix('pos')->name('pos.')->group(function () {
        Route::get('/', [POSController::class, 'index'])->name('dashboard');
        Route::get('/products/search', [POSController::class, 'searchProducts'])->name('products.search');
        Route::get('/products/code', [POSController::class, 'getProductByCode'])->name('products.code');
        Route::get('/products/category/{category}', [POSController::class, 'getProductsByCategory'])->name('products.category');
        Route::post('/sale', [POSController::class, 'createSale'])->name('sale.create');
        
        // Cashier sales reports
        Route::get('/my-sales', [POSController::class, 'mySales'])->name('my-sales');
        Route::get('/my-sales/{sale}', [POSController::class, 'viewInvoice'])->name('invoice.view');
        Route::get('/my-sales/{sale}/print/{format}', [POSController::class, 'printInvoice'])->name('invoice.print');
    });
});

// Middleware to check user role
Route::middleware(['auth'])->group(function () {
    Route::get('/home', function () {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('pos.dashboard');
    })->name('home');
});
