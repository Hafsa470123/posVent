<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Routes API pour les factures (Invoices)
Route::prefix('invoices')->name('api.invoices.')->group(function () {
    // CRUD de base
    Route::get('/', [InvoiceController::class, 'index'])->name('index');
    Route::post('/', [InvoiceController::class, 'store'])->name('store');
    Route::get('/{invoice}', [InvoiceController::class, 'show'])->name('show');
    Route::put('/{invoice}', [InvoiceController::class, 'update'])->name('update');
    Route::delete('/{invoice}', [InvoiceController::class, 'destroy'])->name('destroy');
    
    // Actions spéciales
    Route::post('/{invoice}/hold', [InvoiceController::class, 'hold'])->name('hold');
    Route::post('/{invoice}/complete', [InvoiceController::class, 'complete'])->name('complete');
    Route::post('/{invoice}/cancel', [InvoiceController::class, 'cancel'])->name('cancel');
    
    // Récupérer les données pour la page de création (produits + catégories)
    Route::get('/data/init', [InvoiceController::class, 'apiIndex'])->name('data.init');
});

// Routes API pour les catégories (Categories)
Route::prefix('categories')->name('api.categories.')->group(function () {
    // CRUD de base
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::post('/', [CategoryController::class, 'store'])->name('store');
    Route::get('/{category}', [CategoryController::class, 'show'])->name('show');
    Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
    Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    
    // Toggle statut actif/inactif
    Route::post('/{category}/toggle-active', [CategoryController::class, 'toggleActive'])->name('toggle-active');
    
    // Récupérer toutes les catégories actives avec leurs produits
    Route::get('/active/with-products', [CategoryController::class, 'activeWithProducts'])->name('active.with-products');
});

// Route de test API
Route::get('/ping', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is working!',
        'timestamp' => now()
    ]);
});