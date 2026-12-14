<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class ExampleTest extends TestCase
{
    // Verifica o redirecionamento da página inicial.
    public function test_pagina_inicial_redireciona_para_pedidos(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/pedidos');
    }
}