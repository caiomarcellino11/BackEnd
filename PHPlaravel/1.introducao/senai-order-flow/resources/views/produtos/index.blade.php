@extends('layouts.app')

@section('titulo', 'Produtos Industriais')

@section('conteudo')
<div class="card">

    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Catálogo de Produtos Industriais</h2>

        <a href="{{ route('produtos.create') }}" class="btn">
            Novo Produto
        </a>
    </div>

    @if(session('sucesso'))
        <div class="alerta-sucesso">
            {{ session('sucesso') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Imagem</th>
                <th>SKU</th>
                <th>Produto</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th>Ação</th>
            </tr>
        </thead>

        <tbody>
            @forelse($produtos as $produto)
                <tr>
                    <td>
                        @if($produto->imagem)
                            <img
                                src="{{ asset('storage/' . $produto->imagem) }}"
                                alt="{{ $produto->nome }}"
                                class="imagem-produto"
                            >
                        @else
                            <span style="color: #94a3b8;">
                                Sem imagem
                            </span>
                        @endif
                    </td>

                    <td>{{ $produto->sku }}</td>
                    <td>{{ $produto->nome }}</td>
                    <td>{{ $produto->categoria->nome }}</td>

                    <td style="color: #38bdf8;">
                        R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}
                    </td>

                    <td>{{ $produto->estoque }}</td>

                    <td>
                        <a href="{{ route('produtos.edit', $produto) }}"
                           class="btn">
                            Editar
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        Nenhum produto cadastrado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($produtos->hasPages())
        <div class="pagination">

            @if(!$produtos->onFirstPage())
                <a href="{{ $produtos->previousPageUrl() }}" class="btn">
                    Anterior
                </a>
            @endif

            <span>
                Página {{ $produtos->currentPage() }}
                de {{ $produtos->lastPage() }}
            </span>

            @if($produtos->hasMorePages())
                <a href="{{ $produtos->nextPageUrl() }}" class="btn">
                    Próxima
                </a>
            @endif

        </div>
    @endif

</div>
@endsection