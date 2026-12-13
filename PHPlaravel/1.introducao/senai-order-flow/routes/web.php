<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProdutoController;

// Redireciona a página inicial para os pedidos.
Route::redirect('/', '/pedidos');

// Rotas de pedidos industriais.
Route::prefix('pedidos')->name('pedidos.')->group(function (): void {
    Route::get('/', [PedidoController::class, 'index'])
        ->name('index');

    Route::get('/{numero}', [PedidoController::class, 'show'])
        ->name('show');
});

// Rotas de clientes industriais.
Route::prefix('clientes')->name('clientes.')->group(function (): void {
    Route::get('/', [ClienteController::class, 'index'])
        ->name('index');
});

// Rotas de cadastro, listagem e edição de produtos.
Route::resource('produtos', ProdutoController::class)
    ->except(['show', 'destroy']);