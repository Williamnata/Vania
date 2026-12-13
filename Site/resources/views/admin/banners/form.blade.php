@extends('admin.layout')
@section('titulo', $banner->exists ? 'Editar banner' : 'Novo banner')
@section('conteudo')
<form class="form" method="POST" enctype="multipart/form-data"
      action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}">
  @csrf @if($banner->exists) @method('PUT') @endif
  <label class="full">Título principal<input name="titulo" value="{{ old('titulo', $banner->titulo) }}" required maxlength="90"></label>
  <label class="full">Texto de apoio<textarea name="texto" rows="3" maxlength="250">{{ old('texto', $banner->texto) }}</textarea></label>
  <label>Linha acima do título<small>Ex.: Arcos de balões</small><input name="subtitulo" value="{{ old('subtitulo', $banner->subtitulo) }}" maxlength="60"></label>
  <label>Ordem<input type="number" name="ordem" min="0" value="{{ old('ordem', $banner->ordem ?? 0) }}"></label>
  <label>Texto do botão<input name="botao_texto" value="{{ old('botao_texto', $banner->botao_texto) }}" maxlength="30"></label>
  <label>Link do botão<small>Ex.: #categorias ou #destaques</small><input name="botao_link" value="{{ old('botao_link', $banner->botao_link) }}" maxlength="200"></label>
  <label class="full">Foto do banner<small>Aparece dentro do arco. Formato vertical (3:4) funciona melhor. Sem foto, usamos os balões.</small><input type="file" name="foto" accept="image/*"></label>
  @if($banner->foto_url)<div class="full"><img class="preview" src="{{ $banner->foto_url }}" alt="Foto atual"></div>@endif
  <label class="check full"><input type="checkbox" name="ativo" value="1" @checked(old('ativo', $banner->exists ? $banner->ativo : true))> Mostrar no carrossel</label>
  <div class="full botoes"><button class="btn" type="submit">Salvar</button><a class="btn sec" href="{{ route('admin.banners.index') }}">Cancelar</a></div>
</form>
@endsection
