<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\Equipamento;
use App\Models\OrdemServico;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrdemServicoController extends Controller
{
    /**
     * Lista todas as ordens de manutencao com filtros de status.
     */
    public function index(Request $request): View {
        $filtroStatus = (string)$request->query('status', '');
        $todas = OrdemServico::todas();

        $ordens = $filtroStatus !== '' 
            ? array_filter($todas, fn($o) => $o->status === strtoupper($filtroStatus))
            : $todas;

        return view('ordens.index', [
            'ordens'       => $ordens,
            'filtroAtivo'  => $filtroStatus,
            'titulo'       => 'Gestão de Ordens de Serviço'
        ]);
    }

    /**
     * Exibe o formulario para abertura de nova ordem de servico.
     */
    public function create(): View {
        return view('ordens.create', [
            'equipamentos' => Equipamento::todos(),
            'titulo'       => 'Abertura de Chamado de Manutenção'
        ]);
    }

    /**
     * Valida os dados da requisicao e simula a persistencia da O.S.
     */
    public function store(Request $request): RedirectResponse
    {
    $dados = $request->validate([
        'titulo' => 'required|string|min:5|max:255',
        'equipamento_id' => 'required|integer|exists:equipamentos,id',
        'tipo' => 'required|in:PREVENTIVA,CORRETIVA,PREDITIVA',
        'prioridade' => 'required|in:BAIXA,MEDIA,ALTA,CRITICA',
        'tecnico' => 'required|string|max:255',
        'prazo_limite' => 'required|date_format:Y-m-d|after_or_equal:today',
    ]);

    $dados['codigo'] = 'OS-' . Str::ulid();
    $dados['status'] = 'ABERTA';
    $dados['data_abertura'] = now();

    OrdemServico::create($dados);

    return redirect()->route('ordens.index')
        ->with('mensagem_sucesso', 'Ordem de serviço registrada com sucesso!');
    }

    /**
     * Exibe a ficha tecnica completa da ordem de servico.
     */
    public function show(string $codigo): View
    {
    $ordem = OrdemServico::buscarPorCodigo($codigo);

    abort_if(!$ordem, 404, 'Ordem de serviço não localizada.');

    $equipamento = Equipamento::buscarPorId($ordem->equipamento_id);

    return view('ordens.show', [
        'ordem' => $ordem,
        'equipamento' => $equipamento,
        'titulo' => "Ficha da Ordem {$ordem->codigo}",
    ]);

    }

}    
