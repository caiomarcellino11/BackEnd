<?php

declare(strict_types=1);

use App\Core\Roteador;
use App\Core\Guard\AuthGuard;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\ProdutoController;
use App\Controllers\MovimentacaoController;

// Define o fuso horário da aplicação.
date_default_timezone_set('America/Sao_Paulo');

// Inicializa a sessão da aplicação.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Carrega as classes automaticamente pelo Composer.
require_once dirname(__DIR__) . '/vendor/autoload.php';

$roteador = new Roteador();

// Exercício 3: middleware de registro de acessos.
$registrarExercicio03 = require dirname(__DIR__)
    . '/ex03_middleware_log.php';

$registrarExercicio03($roteador);

// Rotas públicas.
$roteador->registrar(
    'GET',
    '/login',
    [AuthController::class, 'formularioLogin']
);

$roteador->registrar(
    'POST',
    '/login',
    [AuthController::class, 'login']
);

// Permissões de consulta.
$guardConsulta = [
    [AuthGuard::class, ['gestor', 'almoxarife', 'admin']]
];

// Rotas protegidas de consulta.
$roteador->registrar(
    'GET',
    '/',
    [HomeController::class, 'index'],
    $guardConsulta
);

$roteador->registrar(
    'GET',
    '/movimentacoes',
    [MovimentacaoController::class, 'historico'],
    $guardConsulta
);

$roteador->registrar(
    'POST',
    '/logout',
    [AuthController::class, 'logout'],
    $guardConsulta
);

// Permissões operacionais.
$guardOperacional = [
    [AuthGuard::class, ['almoxarife', 'admin']]
];

// Rotas operacionais de produtos.
$roteador->registrar(
    'GET',
    '/produtos/novo',
    [ProdutoController::class, 'formulario'],
    $guardOperacional
);

$roteador->registrar(
    'POST',
    '/produtos/salvar',
    [ProdutoController::class, 'salvar'],
    $guardOperacional
);

// Rotas operacionais de movimentações.
$roteador->registrar(
    'GET',
    '/movimentacoes/novo',
    [MovimentacaoController::class, 'formulario'],
    $guardOperacional
);

$roteador->registrar(
    'POST',
    '/movimentacoes/salvar',
    [MovimentacaoController::class, 'salvar'],
    $guardOperacional
);

// Exercício 1: rotas com parâmetros dinâmicos.
$registrarExercicio01 = require dirname(__DIR__)
    . '/ex01_rota_parametro.php';

$registrarExercicio01($roteador, $guardConsulta);

// Exercício 2: API RESTful de produtos.
$registrarExercicio02 = require dirname(__DIR__)
    . '/ex02_controller_api.php';

$registrarExercicio02($roteador, $guardConsulta);

// Exercício 4: exclusão segura de produtos.
$registrarExercicio04 = require dirname(__DIR__)
    . '/ex04_exclusao_produto.php';

$registrarExercicio04($roteador, $guardOperacional);

// Exercício 5: catálogo com filtro por categoria.
$registrarExercicio05 = require dirname(__DIR__)
    . '/ex05_filtro_catalogo.php';

$registrarExercicio05($roteador, $guardConsulta);

// Despacha a requisição para o Controller responsável.
$roteador->despachar(
    $_SERVER['REQUEST_METHOD'] ?? 'GET',
    $_SERVER['REQUEST_URI'] ?? '/'
);