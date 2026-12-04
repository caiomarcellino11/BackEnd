<?php

declare(strict_types=1);

class Titular
{
    public function __construct(
        private readonly string $nome,
        private readonly string $cpf
    ) {
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getCpf(): string
    {
        return $this->cpf;
    }
}