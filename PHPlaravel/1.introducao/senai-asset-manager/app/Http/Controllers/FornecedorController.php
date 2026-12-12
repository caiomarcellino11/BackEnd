<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class FornecedorController extends Controller
{
    // Lista todos os fornecedores disponíveis.
    public function index(): JsonResponse
    {
        return response()->json($this->listarFornecedores());
    }

    // Exibe os detalhes de um fornecedor específico.
    public function show(int $id): JsonResponse
    {
        $fornecedores = $this->listarFornecedores();

        if (!isset($fornecedores[$id])) {
            return response()->json([
                'erro' => 'Fornecedor não encontrado.',
            ], 404);
        }

        return response()->json($fornecedores[$id]);
    }

    // Disponibiliza os fornecedores simulados.
    private function listarFornecedores(): array
    {
        return [
            1 => [
                'id' => 1,
                'nome' => 'Fornecedor Industrial A',
                'segmento' => 'Equipamentos industriais',
            ],
            2 => [
                'id' => 2,
                'nome' => 'Fornecedor Industrial B',
                'segmento' => 'Componentes eletrônicos',
            ],
        ];
    }
}