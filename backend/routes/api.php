<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\DemandController;
use App\Http\Controllers\Api\ReportController;

Route::get('/clients', [ClientController::class, 'index']);
Route::post('/clients', [ClientController::class, 'store']);
Route::put('/clients/{id}', [ClientController::class, 'update']);
Route::delete('/clients/{id}', [ClientController::class, 'destroy']);

//rotas de Demands
Route::get('/demands', [DemandController::class, 'index']);
Route::post('/demands', [DemandController::class, 'store']);
Route::patch('/demands/{id}', [DemandController::class, 'update']);
Route::patch('/demands/{id}/status', [DemandController::class, 'updateStatus']);
Route::delete('/demands/{id}', [DemandController::class, 'destroy']);

//rota do Relatorio de demandas
Route::get('/reports/client/{id}', [ReportController::class, 'monthlyReport']);
