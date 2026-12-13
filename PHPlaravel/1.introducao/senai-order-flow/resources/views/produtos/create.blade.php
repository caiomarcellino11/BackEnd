@extends('layouts.app')

@section('titulo', 'Cadastrar Produto')

@section('conteudo')
<div class="card">

    <h2>Cadastrar Novo Produto Industrial</h2>

    @if($errors->any())
        <div class="alerta-erro">
            Corrija os campos indicados abaixo.
        </div>
    @endif

    <form action="{{ route('produtos.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label for="categoria_id">Categoria</label>

            <select name="categoria_id" id="categoria_id">
                <option value="">Selecione uma categoria</option>

                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}"
                        @selected(old('categoria_id') == $categoria->id)>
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
                   placeholder="PRD-1042"
                   value="{{ old('sku') }}">

            @error('sku')
                <p class="erro">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="nome">Nome do Produto</label>

            <input type="text"
                   name="nome"
                   id="nome"
                   value="{{ old('nome') }}">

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
                       value="{{ old('preco') }}">

                @error('preco')
                    <p class="erro">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="estoque">Estoque Inicial</label>

                <input type="number"
                       name="estoque"
                       id="estoque"
                       value="{{ old('estoque', 0) }}">

                @error('estoque')
                    <p class="erro">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="form-group">
            <label for="imagem">Imagem do Produto (opcional)</label>

            <input type="file"
                   name="imagem"
                   id="imagem"
                   accept=".jpg,.jpeg,.png,.webp">

            <p style="color: #94a3b8; font-size: 13px;">
                JPG, JPEG, PNG ou WEBP. Máximo de 2 MB.
            </p>

            @error('imagem')
                <p class="erro">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn">
            Salvar Produto
        </button>

        <a href="{{ route('produtos.index') }}"
           class="btn"
           style="background: #334155;">
            Cancelar
        </a>

    </form>

</div>
@endsection