<?php 

declare(strict_types=1);

require_once __DIR__ . '/Titular.php';


// Define o contrato obrigatório dos notificadores.
interface NotificadorInterface
{
    public function notificar(
        Titular $titular,
        string $mensagem

    ): bool;
}