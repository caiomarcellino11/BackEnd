<?php

declare(strict_types=1);

use App\Core\Logger;
use App\Core\Roteador;

// Registra o middleware responsável pelo log de acessos.
return static function (Roteador $roteador): void {
    $roteador->adicionarMiddleware(
        static function (string $metodo, string $uri): void {
            Logger::acesso($metodo, $uri);
        }
    );
};