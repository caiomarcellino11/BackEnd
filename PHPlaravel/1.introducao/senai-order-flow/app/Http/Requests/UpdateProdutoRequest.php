<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\SkuIndustrialRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Padroniza o SKU antes da validação.
    protected function prepareForValidation(): void
    {
        $sku = $this->input('sku');

        if (is_string($sku)) {
            $this->merge([
                'sku' => strtoupper(trim($sku))
            ]);
        }
    }

    // Define as regras de edição.
    public function rules(): array
    {
        $produto = $this->route('produto');

        return [
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'sku' => [
                'required',
                'string',
                'max:20',
                Rule::unique('produtos', 'sku')->ignore($produto),
                new SkuIndustrialRule()
            ],
            'nome' => ['required', 'string', 'min:3', 'max:120'],
            'preco' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'estoque' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
        ];
    }

    // Reutiliza as mensagens do cadastro.
    public function messages(): array
    {
        return (new StoreProdutoRequest())->messages();
    }
}