<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Categoria extends Model
{
    protected $table = 'categorias';

    protected $fillable = [
        'nome',
        'slug'
    ];

    // Uma categoria possui vários produtos.
    public function produtos(): HasMany
    {
        return $this->hasMany(Produto::class);
    }
}