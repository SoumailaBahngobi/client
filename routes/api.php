<?php
// routes/api.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;

/*
|--------------------------------------------------------------------------
| API Routes - Microservice Client
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    
    Route::middleware('auth:sanctum')->group(function () {
        
        Route::prefix('clients')->name('api.clients.')->group(function () {
            // CRUD standard
            Route::get('/', [ClientController::class, 'index'])->name('index');
            Route::post('/', [ClientController::class, 'store'])->name('store');
            Route::get('/{id}', [ClientController::class, 'show'])->name('show');
            Route::put('/{id}', [ClientController::class, 'update'])->name('update');
            Route::delete('/{id}', [ClientController::class, 'destroy'])->name('destroy');
            
            // Actions supplémentaires
            Route::post('/{id}/restore', [ClientController::class, 'restore'])->name('restore');
            Route::delete('/{id}/force', [ClientController::class, 'forceDelete'])->name('force-delete');
            
            // Routes de recherche et filtres
            Route::get('/search/{term}', [ClientController::class, 'search'])->name('search');
            Route::get('/type/{type}', [ClientController::class, 'getByType'])->name('by-type');
            
            // Routes statistiques
            Route::get('/stats/summary', [ClientController::class, 'stats'])->name('stats');
            Route::get('/recent', [ClientController::class, 'recent'])->name('recent');
            
            // Routes d'export
            Route::get('/export/csv', [ClientController::class, 'exportCsv'])->name('export.csv');
            Route::get('/export/json', [ClientController::class, 'exportJson'])->name('export.json');
            
            // Clients supprimés
            Route::get('/trashed/all', [ClientController::class, 'trashed'])->name('trashed');
            
            // Opérations en masse
            Route::post('/bulk/update', [ClientController::class, 'bulkUpdate'])->name('bulk.update');
        });
    });
});

// Route de santé (publique)
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'service' => 'client-microservice',
        'version' => '1.0.0',
        'timestamp' => now()->toIso8601String()
    ]);
})->name('health');