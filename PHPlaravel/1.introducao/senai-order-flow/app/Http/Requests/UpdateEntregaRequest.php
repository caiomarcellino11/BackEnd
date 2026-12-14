<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateEntregaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Define as regras de atualização da entrega.
    public function rules(): array
    {
        $entrega = $this->route('entrega');

        return [
            'codigo_rastreio' => [
                'sometimes', 'string', 'max:30',
                Rule::unique('entregas', 'codigo_rastreio')->ignore($entrega)
            ],
            'motorista' => ['sometimes', 'string', 'min:3', 'max:120'],
            'status' => ['sometimes', Rule::in([
                'AGUARDANDO', 'EM_ROTA', 'ENTREGUE', 'OCORRENCIA'
            ])],
            'previsao_entrega' => ['sometimes', 'date'],
            'entregue_em' => ['nullable', 'date'],
            'observacoes' => ['nullable', 'string', 'max:500']
        ];
    }

    // Reutiliza as mensagens de cadastro.
    public function messages(): array
    {
        return (new StoreEntregaRequest())->messages();
    }
}