<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class AtivoController extends Controller
{
    // Retorna o painel principal de ativos industriais.
    public function index(): View
    {
        $metricas = [
            'totalAtivos' => 42,
            'emOperacao' => 37,
            'emManutencao' => 4,
            'parados' => 1,
            'taxaEficiencia' => 88.5,
        ];

        return view('ativos.index', [
            'metricas' => $metricas,
            'titulo' => 'Painel Geral de Ativos Industriais',
        ]);
    }

    // Retorna o status e diagnóstico da aplicação.
    public function status(): JsonResponse
    {
        return response()->json([
            'plataforma' => config('app.name'),
            'ambiente' => config('app.env'),
            'version_php' => PHP_VERSION,
            'status' => 'ONLINE',
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    // Exercício 1: retorna os indicadores dos setores fabris.
    public function setores(): JsonResponse
    {
        return response()->json([
            [
                'setor' => 'Usinagem',
                'quantidade_maquinas' => 18,
                'eficiencia_media' => '90%',
            ],
            [
                'setor' => 'Estamparia',
                'quantidade_maquinas' => 14,
                'eficiencia_media' => '85%',
            ],
            [
                'setor' => 'Montagem Robótica',
                'quantidade_maquinas' => 10,
                'eficiencia_media' => '92%',
            ],
        ]);
    }

    // Exercício 3: consulta um ativo pelo código patrimonial.
    public function detalhar(string $codigo): JsonResponse
    {
        if (!preg_match('/^PAT-[0-9]{3}$/D', $codigo)) {
            return response()->json([
                'erro' => 'Código inválido. Utilize o formato PAT-001.',
            ], 400);
        }

        $ativos = $this->listarAtivos();

        if (!isset($ativos[$codigo])) {
            return response()->json([
                'erro' => 'Ativo não encontrado.',
            ], 404);
        }

        return response()->json(['codigo' => $codigo] + $ativos[$codigo]);
    }

    // Disponibiliza os dados técnicos simulados dos ativos.
    private function listarAtivos(): array
    {
        return [
            'PAT-001' => [
                'nome' => 'Torno CNC',
                'tensao' => '380 V',
                'horas_uso' => 1250,
            ],
            'PAT-002' => [
                'nome' => 'Prensa Hidráulica',
                'tensao' => '220 V',
                'horas_uso' => 850,
            ],
            'PAT-003' => [
                'nome' => 'Robô Industrial',
                'tensao' => '380 V',
                'horas_uso' => 620,
            ],
        ];
    }
}
