<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipamentoController;
use App\Http\Controllers\OrdemServicoController;
use Illuminate\Support\Facades\Route;

// 1. Redirecionamento para o dashboard.
Route::redirect('/', '/dashboard');

// 2. Painel executivo.
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// 3. Módulo de equipamentos.
Route::resource('equipamentos', EquipamentoController::class)
    ->parameters(['equipamentos' => 'equipamento'])
    ->except(['show']);

// 4. Módulo de ordens de serviço.
Route::prefix('ordens')->name('ordens.')->group(function () {
    Route::get('/', [OrdemServicoController::class, 'index'])
        ->name('index');

    Route::get('/nova', [OrdemServicoController::class, 'create'])
        ->name('create');

    Route::post('/', [OrdemServicoController::class, 'store'])
        ->name('store');

    Route::get('/{codigo}', [OrdemServicoController::class, 'show'])
        ->name('show');
});