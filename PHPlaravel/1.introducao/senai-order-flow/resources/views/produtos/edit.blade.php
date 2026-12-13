@extends('layouts.app')

@section('titulo', 'Editar Produto')

@section('conteudo')
<div class="card">

    <h2>Editar Produto Industrial</h2>

    @if($errors->any())
        <div class="alerta-erro">
            Corrija os campos indicados abaixo.
        </div>
    @endif

    <form action="{{ route('produtos.update', $produto) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="categoria_id">Categoria</label>

            <select name="categoria_id" id="categoria_id">

                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}"
                        @selected(old('categoria_id', $produto->categoria_id) == $categoria->id)>
                        {{ $categoria->nome }}
                    </option>
                @endforeach

            </select>

            @error('categoria_id')
                <p class="erro">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="sku">Código SKU</label>

            <input type="text"
                   name="sku"
                   id="sku"
                   value="{{ old('sku', $produto->sku) }}">

            @error('sku')
                <p class="erro">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="nome">Nome do Produto</label>

            <input type="text"
                   name="nome"
                   id="nome"
                   value="{{ old('nome', $produto->nome) }}">

            @error('nome')
                <p class="erro">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid-stats">

            <div class="form-group">
                <label for="preco">Preço Unitário (R$)</label>

                <input type="number"
                       step="0.01"
                       name="preco"
                       id="preco"
                       value="{{ old('preco', $produto->preco) }}">

                @error('preco')
                    <p class="erro">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="estoque">Estoque</label>

                <input type="number"
                       name="estoque"
                       id="estoque"
                       value="{{ old('estoque', $produto->estoque) }}">

                @error('estoque')
                    <p class="erro">{{ $message }}</p>
                @enderror
            </div>

        </div>

        @if($produto->imagem)
            <div class="form-group">
                <label>Imagem Atual</label>

                <img
                    src="{{ asset('storage/' . $produto->imagem) }}"
                    alt="{{ $produto->nome }}"
                    class="imagem-produto"
                >
            </div>
        @endif

        <div class="form-group">
            <label for="imagem">Nova Imagem (opcional)</label>

            <input type="file"
                   name="imagem"
                   id="imagem"
                   accept=".jpg,.jpeg,.png,.webp">

            <p style="color: #94a3b8; font-size: 13px;">
                Deixe vazio para manter a imagem atual.
            </p>

            @error('imagem')
                <p class="erro">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn">
            Atualizar Produto
        </button>

        <a href="{{ route('produtos.index') }}"
           class="btn"
           style="background: #334155;">
            Cancelar
        </a>

    </form>

</div>
@endsection