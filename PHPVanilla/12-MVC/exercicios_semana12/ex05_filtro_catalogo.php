<?php

declare(strict_types=1);

use App\Core\Roteador;
use App\Controllers\ProdutoController;

// Registra a rota de listagem com filtro por categoria.
return static function (
    Roteador $roteador,
    array $guardConsulta
): void {
    $roteador->registrar(
        'GET',
        '/produtos',
        [ProdutoController::class, 'listar'],
        $guardConsulta
    );
};