<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // Lista todos os clientes cadastrados.
    public function index(): View
    {
        return view('clientes.index', [
            'clientes' => Cliente::all(),
            'titulo' => 'Parceiros e Clientes Industriais',
        ]);
    }

    // Exibe o formulário de cadastro de clientes.
    public function create(): View
    {
        return view('clientes.create', [
            'titulo' => 'Novo Cadastro de Parceiro Industrial',
        ]);
    }

    // Valida e cadastra um novo cliente.
    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'razao_social' => 'required|min:3',
            'cnpj' => 'required|unique:clientes,cnpj',
            'setor' => 'required',
        ]);

        Cliente::create($dados);

        return redirect()->route('clientes.index')
            ->with('sucesso', 'Cliente cadastrado com sucesso.');
    }

    // Exibe os detalhes de um cliente específico.
    public function show(int $id): View
    {
        $cliente = Cliente::findOrFail($id);

        return view('clientes.show', [
            'cliente' => $cliente,
            'titulo' => "Ficha Técnica: {$cliente->razao_social}",
        ]);
    }

    // Exibe o formulário de edição do cliente.
    public function edit(int $id): View
    {
        $cliente = Cliente::findOrFail($id);

        return view('clientes.edit', [
            'cliente' => $cliente,
            'titulo' => "Editar parceiro {$cliente->razao_social}",
        ]);
    }

    // Valida e atualiza os dados do cliente.
    public function update(Request $request, int $id): RedirectResponse
    {
        $dados = $request->validate([
            'razao_social' => 'required|min:3',
            'setor' => 'required',
        ]);

        Cliente::findOrFail($id)->update($dados);

        return redirect()->route('clientes.show', $id)
            ->with('sucesso', 'Dados atualizados com sucesso.');
    }

    // Remove um cliente do sistema.
    public function destroy(int $id): RedirectResponse
    {
        Cliente::findOrFail($id)->delete();

        return redirect()->route('clientes.index')
            ->with('sucesso', 'Parceiro removido do sistema.');
    }

    // Filtra os clientes pelo setor industrial.
    public function filtrarPorSetor(?string $setor = null): View
    {
        $consulta = Cliente::query();

        if ($setor !== null) {
            $consulta->where('setor', 'like', $setor);
        }

        return view('clientes.index', [
            'clientes' => $consulta->get(),
            'titulo' => $setor ? 'Setor: ' . ucfirst($setor)
                : 'Todos os Setores',
        ]);
    }

    // Exercício 1: consulta os contratos do cliente pelo ano.
    public function contratosPorAno(int $cliente, int $ano): JsonResponse
    {
        Cliente::findOrFail($cliente);

        $contratos = $this->listarContratos();

        return response()->json([
            'cliente' => $cliente,
            'ano' => $ano,
            'contratos' => $contratos[$cliente][$ano] ?? [],
        ]);
    }

    // Disponibiliza os contratos simulados dos clientes.
    private function listarContratos(): array
    {
        return [
            1 => [
                2025 => ['Contrato de manutenção preventiva'],
                2026 => ['Contrato de manutenção industrial'],
            ],
            2 => [
                2026 => ['Contrato de suporte técnico'],
            ],
        ];
    }

    // Exercício 3: retorna os metadados de origem da requisição.
    public function origemRequisicao(Request $request): JsonResponse
    {
        return response()->json([
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ], 200);
    }

    // Exercício 4: contabiliza os parceiros industriais ativos.
    public function auditoriaClientes(): JsonResponse
    {
        $totalAtivos = Cliente::where('status', 'ATIVO')->count();

        return response()->json([
            'total_parceiros_ativos' => $totalAtivos,
        ], 200);
    }

    // Exercício 5: alterna exclusivamente o status do cliente.
    public function alterarStatus(Request $request, int $id): RedirectResponse
    {
        $cliente = Cliente::findOrFail($id);

        $cliente->status = $cliente->status === 'ATIVO'
            ? 'SUSPENSO'
            : 'ATIVO';

        $cliente->save();

        $request->session()->flash(
            'sucesso',
            'Status do cliente atualizado com sucesso.'
        );

        return redirect()->route('clientes.index');
    }
}