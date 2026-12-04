<?php

declare(strict_types=1);

use App\Core\Roteador;
use App\Controllers\ProdutoController;

// Registra a rota protegida de exclusão de produtos.
return static function (
    Roteador $roteador,
    array $guardOperacional
): void {
    $roteador->registrar(
        'POST',
        '/produtos/excluir',
        [ProdutoController::class, 'excluir'],
        $guardOperacional
    );
};