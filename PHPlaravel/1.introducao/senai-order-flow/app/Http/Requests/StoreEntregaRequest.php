<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreEntregaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Define as regras de cadastro da entrega.
    public function rules(): array
    {
        return [
            'pedido_id' => ['required', 'integer', 'exists:pedidos,id'],
            'codigo_rastreio' => [
                'required', 'string', 'max:30',
                'unique:entregas,codigo_rastreio'
            ],
            'motorista' => ['required', 'string', 'min:3', 'max:120'],
            'status' => ['sometimes', Rule::in([
                'AGUARDANDO', 'EM_ROTA', 'ENTREGUE', 'OCORRENCIA'
            ])],
            'previsao_entrega' => ['required', 'date'],
            'observacoes' => ['nullable', 'string', 'max:500']
        ];
    }

    // Mensagens personalizadas de validação.
    public function messages(): array
    {
        return [
            'pedido_id.required' => 'O pedido vinculado é obrigatório.',
            'pedido_id.exists' => 'O pedido informado não existe.',
            'codigo_rastreio.required' => 'O código de rastreio é obrigatório.',
            'codigo_rastreio.unique' => 'Este código de rastreio já está em uso.',
            'motorista.required' => 'Informe o nome do motorista responsável.',
            'motorista.min' => 'O nome do motorista deve ter pelo menos 3 caracteres.',
            'status.in' => 'Status inválido. Use: AGUARDANDO, EM_ROTA, ENTREGUE ou OCORRENCIA.',
            'previsao_entrega.required' => 'Informe a data prevista para entrega.',
            'previsao_entrega.date' => 'Informe uma data válida.',
            'entregue_em.date' => 'Informe uma data de entrega válida.',
            'observacoes.max' => 'As observações devem ter até 500 caracteres.'
        ];
    }
}