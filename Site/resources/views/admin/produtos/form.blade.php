@extends('admin.layout')
@section('titulo', $produto->exists ? 'Editar peça' : 'Nova peça')
@section('conteudo')
<form class="form" method="POST" enctype="multipart/form-data"
      action="{{ $produto->exists ? route('admin.produtos.update', $produto) : route('admin.produtos.store') }}">
  @csrf @if($produto->exists) @method('PUT') @endif
  <label>Categoria
    <select name="categoria_id" required>
      <option value="">Escolha...</option>
      @foreach($categorias as $c)<option value="{{ $c->id }}" @selected(old('categoria_id', $produto->categoria_id ?? request('categoria')) == $c->id)>{{ $c->nome }}</option>@endforeach
    </select>
  </label>
  <label>Nome da peça<input name="nome" value="{{ old('nome', $produto->nome) }}" required maxlength="120"></label>
  <label class="full">Descrição<textarea name="descricao" rows="4" maxlength="1000">{{ old('descricao', $produto->descricao) }}</textarea></label>
  <label>Preço (R$)<input type="number" name="preco" step="0.01" min="0" value="{{ old('preco', $produto->preco) }}" required></label>
  <label>Foto<small>JPG ou PNG, até 8 MB.</small><input type="file" name="foto" accept="image/*"></label>
  @if($produto->foto_url)<div class="full"><img class="preview" src="{{ $produto->foto_url }}" alt="Foto atual"></div>@endif
  <label class="check"><input type="checkbox" name="preco_a_partir" value="1" @checked(old('preco_a_partir', $produto->exists ? $produto->preco_a_partir : true))> Mostrar "A partir de" antes do preço</label>
  <label class="check"><input type="checkbox" name="destaque" value="1" @checked(old('destaque', $produto->destaque))> Destacar na página inicial</label>
  <label class="check full"><input type="checkbox" name="ativo" value="1" @checked(old('ativo', $produto->exists ? $produto->ativo : true))> Mostrar no site</label>
  <div class="full botoes"><button class="btn" type="submit">Salvar</button><a class="btn sec" href="{{ route('admin.produtos.index') }}">Cancelar</a></div>
</form>
@endsection
