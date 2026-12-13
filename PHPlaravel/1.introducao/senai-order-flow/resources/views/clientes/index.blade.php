@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')

<div class="card">

    <h2>{{ $titulo }}</h2>

    <table>
        <thead>
            <tr>
                <th>Razão Social</th>
                <th>CNPJ</th>
                <th>Contato</th>
                <th>Limite de Crédito</th>
                <th>Condição de Faturamento</th>
                <th>Total de Pedidos</th>
            </tr>
        </thead>

        <tbody>
            @forelse($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->razao_social }}</td>

                    <td>{{ $cliente->cnpj }}</td>

                    <td>{{ $cliente->email }}</td>

                    <td style="color: #4ade80;">
                        R$ {{ number_format(
                            (float) ($cliente->perfilFinanceiro->limite_credito ?? 0),
                            2, ',', '.'
                        ) }}
                    </td>

                    <td>
                        {{ $cliente->perfilFinanceiro->dias_faturamento ?? 0 }}
                        dias
                    </td>

                    <td>{{ $cliente->pedidos_count }} pedido(s)</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        Nenhum cliente cadastrado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection