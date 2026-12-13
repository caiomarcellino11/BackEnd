<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Cliente extends Model
{
    protected $table = 'clientes';

    protected $fillable = [
        'razao_social',
        'cnpj',
        'email',
        'telefone'
    ];

    // Relacionamento 1:1 com o perfil financeiro.
    public function perfilFinanceiro(): HasOne
    {
        return $this->hasOne(PerfilFinanceiro::class);
    }

    // Relacionamento 1:N com os pedidos.
    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }
}