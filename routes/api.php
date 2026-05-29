<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use app\Http\Controllers\Api\ClientController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// routes/api.php
Route::apiResource('clients', ClientController::class);
Route::apiResource('clients', App\Http\Controllers\Api\ClientController::class);

// Routes supplémentaires
Route::get('clients/export/csv', [ClientController::class, 'exportCsv']);
Route::get('clients/stats/summary', [ClientController::class, 'statistics']);
Route::post('clients/bulk-delete', [ClientController::class, 'bulkDelete']);