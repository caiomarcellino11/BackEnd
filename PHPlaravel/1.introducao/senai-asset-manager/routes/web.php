<?php

declare(strict_types=1);

use App\Http\Controllers\AtivoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\Produtocontroller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;

// Painel principal de ativos.
Route::get('/', [AtivoController::class, 'index'])
    ->name('ativos.index');

// Rota de diagnóstico da aplicação.
Route::get('/status', [AtivoController::class, 'status'])
    ->name('ativos.status');

// Telemetria dos setores fabris.
Route::get('/setores', [AtivoController::class, 'setores'])
    ->name('ativos.setores');

// Consulta de ativo pelo código patrimonial.
Route::get('/ativos/{codigo}', [AtivoController::class, 'detalhar'])
    ->name('ativos.detalhar');

// Rota de filtragem de clientes por setor.
Route::get('/clientes/setor/{setor?}',
    [ClienteController::class, 'filtrarPorSetor'])
    ->whereAlphaNumeric('setor')
    ->name('clientes.setor');

// Exercício 1: consulta de contratos com restrições compostas.
Route::get('/clientes/{cliente}/contratos/{ano}',
    [ClienteController::class, 'contratosPorAno'])
    ->whereNumber('cliente')
    ->where('ano', '[0-9]{4}')
    ->name('clientes.contratos');

// Exercício 5: alteração parcial do status do cliente.
Route::patch('/clientes/{id}/status',
    [ClienteController::class, 'alterarStatus'])
    ->whereNumber('id')
    ->name('clientes.status');

// Rotas RESTful de clientes.
Route::resource('clientes', ClienteController::class)
    ->whereNumber('cliente');

// Rotas RESTful de clientes.
Route::resource('clientes', ClienteController::class)
    ->whereNumber('cliente');

// Exercício 3: telemetria de origem da requisição HTTP.
Route::get('/clientes/origem',
    [ClienteController::class, 'origemRequisicao'])
    ->name('clientes.origem');

// Rotas RESTful de produtos.
Route::resource('produtos', Produtocontroller::class)
    ->whereNumber('produto');

// Exercício 2: recurso público de fornecedores somente para leitura.
Route::resource('fornecedores', FornecedorController::class)
    ->only(['index', 'show'])
    ->parameters(['fornecedores' => 'fornecedor'])
    ->whereNumber('fornecedor');

// Exercício 4: agrupamento de rotas administrativas.
Route::prefix('admin')
    ->name('admin.')
    ->middleware('throttle:60,1')
    ->group(function (): void {
        Route::get('/auditoria/clientes',
            [ClienteController::class, 'auditoriaClientes'])
            ->name('auditoria.clientes');
    });

// Verifica a saúde da aplicação.
Route::get('/healthz', function (): JsonResponse {
    return response()->json([
        'status' => 'UP',
        'uptime_segundos' => round(microtime(true) - LARAVEL_START, 3),
        'memoria_mb' => round(memory_get_usage(true) / 1024 / 1024, 2),
    ], 200);
})->name('healthz');