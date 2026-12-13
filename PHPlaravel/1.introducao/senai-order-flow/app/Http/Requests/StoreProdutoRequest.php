<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\SkuIndustrialRule;
use Illuminate\Foundation\Http\FormRequest;

final class StoreProdutoRequest extends FormRequest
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

    // Define as regras de cadastro.
    public function rules(): array
    {
        return [
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'sku' => ['required', 'string', 'max:20',
                'unique:produtos,sku', new SkuIndustrialRule()],
            'nome' => ['required', 'string', 'min:3', 'max:120'],
            'preco' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'estoque' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
        ];
    }

    // Mensagens personalizadas de validação.
    public function messages(): array
    {
        return [
            'categoria_id.required' => 'Selecione uma categoria.',
            'categoria_id.exists' => 'A categoria selecionada não existe.',
            'sku.required' => 'Informe o código SKU.',
            'sku.unique' => 'Este SKU já está cadastrado.',
            'nome.required' => 'Informe o nome do produto.',
            'nome.min' => 'O nome deve possuir pelo menos 3 caracteres.',
            'nome.max' => 'O nome deve possuir até 120 caracteres.',
            'preco.required' => 'Informe o preço do produto.',
            'preco.numeric' => 'O preço deve ser numérico.',
            'preco.gt' => 'O preço deve ser maior que zero.',
            'preco.max' => 'O preço ultrapassa o limite permitido.',
            'estoque.required' => 'Informe o estoque.',
            'estoque.integer' => 'O estoque deve ser um número inteiro.',
            'estoque.min' => 'O estoque não pode ser negativo.',
            'estoque.max' => 'O estoque ultrapassa o limite permitido.',
            'imagem.image' => 'Envie uma imagem válida.',
            'imagem.mimes' => 'Utilize JPG, JPEG, PNG ou WEBP.',
            'imagem.max' => 'A imagem não pode ultrapassar 2 MB.'
        ];
    }
}