<?php
// routes/web.php

use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Interface d'administration
|--------------------------------------------------------------------------
*/

// Routes pour l'interface web (sans auth sanctum, utilise la session classique)
Route::middleware('web')->prefix('clients')->name('clients.')->group(function () {
    // Pages (retournent des vues)
    Route::get('/', [ClientController::class, 'webIndex'])->name('index');
    Route::get('/create', [ClientController::class, 'webCreate'])->name('create');
    Route::get('/{id}', [ClientController::class, 'webShow'])->name('show');
    Route::get('/{id}/edit', [ClientController::class, 'webEdit'])->name('edit');
    Route::get('/stats', [ClientController::class, 'webStats'])->name('stats');
    
    // Actions (redirect après traitement)
    Route::post('/', [ClientController::class, 'webStore'])->name('store');
    Route::put('/{id}', [ClientController::class, 'webUpdate'])->name('update');
    Route::delete('/{id}', [ClientController::class, 'webDestroy'])->name('destroy');
});

// Redirection par défaut
Route::get('/', function () {
    return redirect()->route('clients.index');
});