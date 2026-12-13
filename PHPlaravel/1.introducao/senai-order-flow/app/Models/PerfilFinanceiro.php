<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class PerfilFinanceiro extends Model
{
    protected $table = 'perfis_financeiros';

    protected $fillable = [
        'cliente_id',
        'limite_credito',
        'dias_faturamento',
        'status_credito'
    ];

    // O perfil financeiro pertence a um cliente.
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }
}