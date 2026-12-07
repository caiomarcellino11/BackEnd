<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Modelo representativo de um ativo fabril.
final class Ativo extends Model
{
    use HasFactory;

    // Define a tabela utilizada pelo modelo.
    protected $table = 'ativos';

    // Define os atributos permitidos para preenchimento.
    protected $fillable = [
        'codigo_patrimonio',
        'nome',
        'setor',
        'status',
        'tensao_operacao',
        'horas_trabalhadas',
    ];
}