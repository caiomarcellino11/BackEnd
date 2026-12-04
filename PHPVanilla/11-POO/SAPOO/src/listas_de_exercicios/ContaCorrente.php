<?php

declare(strict_types=1);

require_once __DIR__ . '/ContaBancaria.php';

class ContaCorrente extends ContaBancaria
{
    public function __construct(Titular $titular)
    {
        parent::__construct($titular);
    }

    public function sacar(float $valor): void
    {
        $this->debitar($valor);
    }
}