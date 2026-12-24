<?php

use App\Http\Controllers\Api\V1\ChipController;
use App\Http\Controllers\Api\V1\EquipamentoController;
use App\Http\Controllers\Api\V1\LicencaController;
use App\Http\Controllers\Api\V1\MeController;
use Illuminate\Support\Facades\Route;

// Rota padrão /api/user do Sanctum removida: o perfil fica em /api/v1/me, com ability e resource sem dados sensíveis.

// API REST v1 — somente leitura + atualização de status.
Route::prefix('v1')
    ->middleware(['auth:sanctum', 'throttle:60,1', 'api.active'])
    ->group(function () {
        // Perfil do usuário autenticado.
        Route::get('/me', MeController::class)
            ->middleware('ability:leitura');

        // Equipamentos.
        Route::get('/equipamentos', [EquipamentoController::class, 'index'])
            ->middleware('ability:leitura');
        Route::get('/equipamentos/{equipamento}', [EquipamentoController::class, 'show'])
            ->middleware('ability:leitura');
        Route::patch('/equipamentos/{equipamento}/status', [EquipamentoController::class, 'updateStatus'])
            ->middleware('ability:escrita');

        // Licenças.
        Route::get('/licencas', [LicencaController::class, 'index'])
            ->middleware('ability:leitura');
        Route::get('/licencas/{licenca}', [LicencaController::class, 'show'])
            ->middleware('ability:leitura');

        // Chips.
        Route::get('/chips', [ChipController::class, 'index'])
            ->middleware('ability:leitura');
        Route::get('/chips/{chip}', [ChipController::class, 'show'])
            ->middleware('ability:leitura');
    });
