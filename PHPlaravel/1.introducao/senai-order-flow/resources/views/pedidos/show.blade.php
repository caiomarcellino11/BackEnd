@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')

<div class="card">

    <h2>{{ $pedido->numero_pedido }}</h2>

    <p>
        Emissão:
        {{ date('d/m/Y', strtotime($pedido->data_pedido)) }}
    </p>

    <x-badge-status :status="$pedido->status" />

    <div style="
        background: #0f172a;
        padding: 15px;
        margin: 20px 0;
        border-radius: 6px;
        border: 1px solid #334155;
    ">

        <h3>Dados do Cliente</h3>

        <p>
            <strong>Razão Social:</strong>
            {{ $pedido->cliente->razao_social }}
        </p>

        <p>
            <strong>CNPJ:</strong>
            {{ $pedido->cliente->cnpj }}
        </p>

        <p>
            <strong>Limite de Crédito:</strong>

            R$ {{ number_format(
                (float) ($pedido->cliente->perfilFinanceiro->limite_credito ?? 0),
                2, ',', '.'
            ) }}
        </p>

    </div>

    <h3>Itens da Cotação</h3>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Produto</th>
                <th>Categoria</th>
                <th>Quantidade</th>
                <th>Preço Unitário</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach($pedido->produtos as $produto)

                @php
                    $subtotal = $produto->pivot->quantidade
                        * $produto->pivot->preco_unitario;
                @endphp

                <tr>
                    <td>{{ $produto->sku }}</td>

                    <td>{{ $produto->nome }}</td>

                    <td>{{ $produto->categoria->nome }}</td>

                    <td>{{ $produto->pivot->quantidade }}</td>

                    <td>
                        R$ {{ number_format(
                            (float) $produto->pivot->preco_unitario,
                            2, ',', '.'
                        ) }}
                    </td>

                    <td style="color: #4ade80;">
                        R$ {{ number_format($subtotal, 2, ',', '.') }}
                    </td>
                </tr>

            @endforeach
        </tbody>
    </table>

    <div style="text-align: right; margin-top: 25px;">
        <strong>Valor Total do Pedido:</strong>

        <strong style="color: #38bdf8; font-size: 24px;">
            R$ {{ number_format(
                (float) $pedido->valor_total, 2, ',', '.'
            ) }}
        </strong>
    </div>

    <div style="margin-top: 25px;">
        <a href="{{ route('pedidos.index') }}" class="btn">
            Voltar aos Pedidos
        </a>
    </div>

</div>

@endsection