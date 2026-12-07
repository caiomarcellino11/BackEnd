<?php

declare(strict_types=1);

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

// Comando original do Laravel.
Artisan::command('inspire', function (): void {
    $this->comment(Inspiring::quote());
})->purpose('Exibe uma frase motivacional');

// Exercício 2: exibe o status da plataforma industrial.
Artisan::command('senai:status', function (): void {
    $plataforma = config('app.name');
    $ambiente = config('app.env');
    $ativosOperacionais = 37;

    $this->info("<fg=blue>{$plataforma}</>");
    $this->line("Ambiente ativo: {$ambiente}");
    $this->line("Total de ativos operacionais: {$ativosOperacionais}");
})->purpose('Exibe o status da plataforma SENAI');