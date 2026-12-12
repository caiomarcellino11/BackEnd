<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class OrdemServico extends Model
{
    protected $table = 'orden_servicos';

    protected $fillable = [
        'codigo',
        'titulo',
        'equipamento_id',
        'tipo',
        'prioridade',
        'status',
        'tecnico',
        'data_abertura',
        'prazo_limite',
    ];

    // Retornar o catálogo de ordens de serviço.
    public static function todas(): array
    {
        return self::query()->get()->all();
    }

    // Localizar uma ordem de serviço pelo código único.
    public static function buscarPorCodigo(string $codigo): ?self
    {
        return self::query()->where('codigo', $codigo)->first();
    }
}