<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Profile Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | POS Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');

    /*
    |--------------------------------------------------------------------------
    | Invoice Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('invoices')->name('invoices.')->group(function () {

        // CRUD
        Route::get('/', [InvoiceController::class, 'index'])->name('index');
        Route::get('/create', [InvoiceController::class, 'create'])->name('create');
        Route::post('/', [InvoiceController::class, 'store'])->name('store');
        Route::get('/{invoice}', [InvoiceController::class, 'show'])->name('show');
        Route::get('/{invoice}/edit', [InvoiceController::class, 'edit'])->name('edit');
        Route::put('/{invoice}', [InvoiceController::class, 'update'])->name('update');
        Route::delete('/{invoice}', [InvoiceController::class, 'destroy'])->name('destroy');

        // Status actions
        Route::post('/{invoice}/hold', [InvoiceController::class, 'hold'])->name('hold');
        Route::post('/{invoice}/complete', [InvoiceController::class, 'complete'])->name('complete');
        Route::post('/{invoice}/cancel', [InvoiceController::class, 'cancel'])->name('cancel');

        // Print & Download
        Route::get('/{invoice}/print', [InvoiceController::class, 'print'])->name('print');
        Route::get('/{invoice}/download', [InvoiceController::class, 'download'])->name('download');

        // Filters
        Route::get('/status/completed', [InvoiceController::class, 'completed'])->name('completed');
        Route::get('/status/hold', [InvoiceController::class, 'onHold'])->name('on-hold');
        Route::get('/status/draft', [InvoiceController::class, 'draft'])->name('draft');
        Route::get('/status/cancelled', [InvoiceController::class, 'cancelled'])->name('cancelled');
    });

    /*
    |--------------------------------------------------------------------------
    | Category Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::get('/{category}', [CategoryController::class, 'show'])->name('show');
        Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');

        Route::post('/{category}/toggle-active', [CategoryController::class, 'toggleActive'])
            ->name('toggle-active');
    });

    /*
    |--------------------------------------------------------------------------
    | Product Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{product}', [ProductController::class, 'show'])->name('show');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');

        Route::post('/{product}/toggle-active', [ProductController::class, 'toggleActive'])
            ->name('toggle-active');

        Route::get('/category/{category}', [ProductController::class, 'byCategory'])
            ->name('by-category');

        Route::get('/search/{term}', [ProductController::class, 'search'])
            ->name('search');
    });

    /*
    |--------------------------------------------------------------------------
    | API Routes (POS AJAX)
    |--------------------------------------------------------------------------
    */
    Route::prefix('api')->name('api.')->group(function () {

        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [ProductController::class, 'apiIndex'])->name('index');
            Route::get('/{product}', [ProductController::class, 'apiShow'])->name('show');
            Route::get('/category/{category}', [ProductController::class, 'apiByCategory'])->name('by-category');
            Route::get('/search/{term}', [ProductController::class, 'apiSearch'])->name('search');
        });

        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [CategoryController::class, 'apiIndex'])->name('index');
            Route::get('/active', [CategoryController::class, 'activeWithProducts'])->name('active');
        });

        Route::prefix('invoices')->name('invoices.')->group(function () {
            Route::get('/stats', [InvoiceController::class, 'stats'])->name('stats');
            Route::get('/recent', [InvoiceController::class, 'recent'])->name('recent');
        });
    });
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
