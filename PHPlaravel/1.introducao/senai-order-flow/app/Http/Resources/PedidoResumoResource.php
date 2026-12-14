<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class PedidoResumoResource extends JsonResource
{
    // Retorna somente os dados necessários do pedido.
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'numero_pedido' => $this->numero_pedido,
            'status' => $this->status,
            'valor_total' => (float) $this->valor_total,
            'cliente' => $this->whenLoaded('cliente', fn () => [
                'id' => $this->cliente->id,
                'razao_social' => $this->cliente->razao_social
            ])
        ];
    }
}