<?php

declare(strict_types=1);

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\AtivoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\Produtocontroller;
use Illuminate\Support\Facades\Route;

// Painel principal de ativos.
Route::get('/', [AtivoController::class, 'index'])
    ->name('ativos.index');

// Rota de diagnóstico da aplicação.
Route::get('/status', [AtivoController::class, 'status'])
    ->name('ativos.status');

// Exercício 1: telemetria dos setores fabris.
Route::get('/setores', [AtivoController::class, 'setores'])
    ->name('ativos.setores');

// Exercício 3: consulta de ativo pelo código patrimonial.
Route::get('/ativos/{codigo}', [AtivoController::class, 'detalhar'])
    ->name('ativos.detalhar');    

// Rota de filtragem de clientes por setor.
Route::get('/clientes/setor/{setor?}',
    [ClienteController::class, 'filtrarPorSetor'])
    ->name('clientes.setor')
    ->whereAlphaNumeric('setor');

// Rotas RESTful de clientes.
Route::resource('clientes', ClienteController::class)
    ->whereNumber('cliente');

// Rotas RESTful de produtos.
Route::resource('produtos', Produtocontroller::class)
    ->whereNumber('produto');

// Exercício 5: verifica a saúde da aplicação.
Route::get('/healthz', function (): JsonResponse {
    return response()->json([
        'status' => 'UP',
        'uptime_segundos' => round(microtime(true) - LARAVEL_START, 3),
        'memoria_mb' => round(memory_get_usage(true) / 1024 / 1024, 2),
    ], 200);
})->name('healthz');