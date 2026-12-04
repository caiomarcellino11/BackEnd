<?php

declare(strict_types=1);

use App\Core\Roteador;
use App\Controllers\ProdutoController;

// Registra as rotas dinâmicas do exercício 1.
return static function (
    Roteador $roteador,
    array $guardConsulta
): void {
    $roteador->registrar(
        'GET',
        '/produtos/{id}',
        [ProdutoController::class, 'detalhar'],
        $guardConsulta
    );

    $roteador->registrar(
        'GET',
        '/produtos/detalhe/{id}',
        [ProdutoController::class, 'detalhar'],
        $guardConsulta
    );
};