@extends('admin.layout')
@section('titulo', $categoria->exists ? 'Editar categoria' : 'Nova categoria')
@section('conteudo')
<form class="form" method="POST" enctype="multipart/form-data"
      action="{{ $categoria->exists ? route('admin.categorias.update', $categoria) : route('admin.categorias.store') }}">
  @csrf @if($categoria->exists) @method('PUT') @endif
  <label class="full">Nome<input name="nome" value="{{ old('nome', $categoria->nome) }}" required maxlength="80"></label>
  <label class="full">Descrição curta<input name="descricao" value="{{ old('descricao', $categoria->descricao) }}" maxlength="150"></label>
  <label>Foto da categoria<small>JPG ou PNG, até 8 MB. Formato vertical funciona melhor.</small><input type="file" name="foto" accept="image/*"></label>
  <label>Ordem de exibição<input type="number" name="ordem" min="0" value="{{ old('ordem', $categoria->ordem ?? 0) }}"></label>
  @if($categoria->foto_url)<div class="full"><img class="preview" src="{{ $categoria->foto_url }}" alt="Foto atual"></div>@endif
  <label class="check full"><input type="checkbox" name="ativo" value="1" @checked(old('ativo', $categoria->exists ? $categoria->ativo : true))> Mostrar no site</label>
  <div class="full botoes"><button class="btn" type="submit">Salvar</button><a class="btn sec" href="{{ route('admin.categorias.index') }}">Cancelar</a></div>
</form>
@endsection
