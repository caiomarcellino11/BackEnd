@extends('layouts.app')

@section('titulo', 'Gestão de Pedidos B2B')

@section('conteudo')

<div class="card">

    <h2>Pedidos e Suprimentos Industriais</h2>

    <p style="color: #4ade80;">
        Eager Loading Ativo (Zero N+1)
    </p>

    <div class="grid-stats">

        <x-card-kpi
            titulo="Total de Pedidos"
            :valor="$totalPedidos"
        />

        <x-card-kpi
            titulo="Faturamento Aprovado"
            :valor="'R$ ' . number_format($totalFaturado, 2, ',', '.')"
            cor="#4ade80"
        />

    </div>

    {{-- Filtros por status --}}
    <div class="filtros">

        <a href="{{ route('pedidos.index') }}"
           class="btn"
           style="background: {{ $statusFiltro === '' ? '#0284c7' : '#334155' }}">
            Todos
        </a>

        <a href="{{ route('pedidos.index', ['status' => 'aprovado']) }}"
           class="btn"
           style="background: {{ $statusFiltro === 'aprovado' ? '#0284c7' : '#334155' }}">
            Aprovados
        </a>

        <a href="{{ route('pedidos.index', ['status' => 'pendente']) }}"
           class="btn"
           style="background: {{ $statusFiltro === 'pendente' ? '#0284c7' : '#334155' }}">
            Pendentes
        </a>

    </div>

    <table>
        <thead>
            <tr>
                <th>Número</th>
                <th>Cliente Industrial</th>
                <th>Classificação de Crédito</th>
                <th>Qtd. Itens</th>
                <th>Valor Total</th>
                <th>Status</th>
                <th>Ação</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pedidos as $pedido)
                <tr>
                    <td>{{ $pedido->numero_pedido }}</td>

                    <td>{{ $pedido->cliente->razao_social }}</td>

                    <td>
                        <x-badge-status
                            :status="$pedido->cliente->perfilFinanceiro->status_credito ?? 'NORMAL'"
                        />
                    </td>

                    <td>{{ $pedido->produtos_count }}</td>

                    <td style="color: #38bdf8;">
                        R$ {{ number_format((float) $pedido->valor_total, 2, ',', '.') }}
                    </td>

                    <td>
                        <x-badge-status :status="$pedido->status" />
                    </td>

                    <td>
                        <a href="{{ route('pedidos.show', $pedido->numero_pedido) }}"
                           class="btn">
                            Ver Itens
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        Nenhum pedido localizado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($pedidos->hasPages())
        <div class="pagination">

            @if(!$pedidos->onFirstPage())
                <a href="{{ $pedidos->previousPageUrl() }}" class="btn">
                    Anterior
                </a>
            @endif

            <span>
                Página {{ $pedidos->currentPage() }}
                de {{ $pedidos->lastPage() }}
            </span>

            @if($pedidos->hasMorePages())
                <a href="{{ $pedidos->nextPageUrl() }}" class="btn">
                    Próxima
                </a>
            @endif

        </div>
    @endif

</div>

@endsection