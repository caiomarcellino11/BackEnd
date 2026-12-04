<?php

declare(strict_types=1);

use App\Core\Roteador;
use App\Controllers\ProdutoController;

// Registra a rota RESTful do catálogo de produtos.
return static function (
    Roteador $roteador,
    array $guardConsulta
): void {
    $roteador->registrar(
        'GET',
        '/api/produtos',
        [ProdutoController::class, 'listarApi'],
        $guardConsulta
    );
};