<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class EntregaResource extends JsonResource
{
    // Padroniza a resposta JSON da entrega.
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'codigo_rastreio' => $this->codigo_rastreio,
            'motorista' => $this->motorista,
            'status' => $this->status,
            'previsao_entrega' => $this->previsao_entrega?->format('Y-m-d'),
            'entregue_em' => $this->entregue_em?->toIso8601String(),
            'observacoes' => $this->observacoes,
            'pedido' => new PedidoResumoResource($this->whenLoaded('pedido')),
            'criado_em' => $this->created_at?->toIso8601String()
        ];
    }
}