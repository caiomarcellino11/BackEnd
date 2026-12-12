<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipamento extends Model
{
    protected $table = 'equipamentos';

    protected $fillable = [
        'tag',
        'nome',
        'setor',
        'criticidade',
        'status',
    ];

    // Buscar equipamento pelo identificador.
    public static function buscarPorId(int $id): ?self
    {
        return self::query()->find($id);
    }

    // Listar todos os equipamentos cadastrados.
    public static function todos(): array
    {
        return self::query()->get()->all();
    }
}